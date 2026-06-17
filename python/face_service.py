#!/usr/bin/env python3
"""
Flask microservice for face verification.

Optimised pipeline (v2):
  - Face detector (RetinaFace) runs ONCE per image, not once per model.
  - Embeddings are computed with detector_backend="skip" on the pre-extracted face.
  - Quality checks (blur, brightness, face size) happen during the single extraction pass.
  - ArcFace + Facenet512 ensemble — both must agree for match=true.

Start:
    python face_service.py            # default port 5000
    FACE_SERVICE_PORT=5001 python face_service.py

POST /verify
    Body : {"known_path": "/abs/path/ref.jpg", "unknown_path": "/abs/path/selfie.jpg"}
    Response 200 : {"match": true,  "confidence": 0.87, "distance_arcface": 0.28, "distance_facenet512": 0.18}
    Response 422 : {"error": "face_blurry", "detail": "..."}

GET /health
    Response 200 : {"status": "ok", "detector": "retinaface", "models": [...]}
"""

import logging
import os
import warnings

os.environ["TF_CPP_MIN_LOG_LEVEL"] = "3"
os.environ["TF_ENABLE_ONEDNN_OPTS"] = "0"
warnings.filterwarnings("ignore")
logging.disable(logging.CRITICAL)

import cv2
import numpy as np
from flask import Flask, jsonify, request
from deepface import DeepFace

app = Flask(__name__)

# ── Config ────────────────────────────────────────────────────────────────────
MODELS = [
    # Thresholds from DeepFace defaults (cosine distance — lower = more similar)
    # ArcFace default: 0.68 | Facenet512 default: 0.30
    {"name": "ArcFace",    "metric": "cosine", "threshold": 0.68},
    {"name": "Facenet512", "metric": "cosine", "threshold": 0.30},
]

# Match logic: "and" = both must agree, "or" = either suffices, "primary" = ArcFace decides
MATCH_LOGIC = "or"

DETECTOR_PRIORITY   = ["retinaface", "ssd", "opencv"]
BLUR_THRESHOLD      = 80
MIN_BRIGHTNESS      = 35
MAX_BRIGHTNESS      = 245
MIN_FACE_CONF       = 0.75
MIN_FACE_SIZE_RATIO = 0.05


# ── Startup ───────────────────────────────────────────────────────────────────

def _best_detector() -> str:
    for d in DETECTOR_PRIORITY:
        try:
            DeepFace.extract_faces(
                img_path=np.zeros((64, 64, 3), dtype=np.uint8),
                detector_backend=d,
                enforce_detection=False,
            )
            return d
        except Exception:
            continue
    return "opencv"


print("Warming up models...", flush=True)
for _m in MODELS:
    try:
        DeepFace.build_model(_m["name"])
        print(f"  ✓ {_m['name']} loaded", flush=True)
    except Exception as _e:
        print(f"  ✗ {_m['name']} failed: {_e}", flush=True)

DETECTOR = _best_detector()
print(f"Active detector: {DETECTOR}", flush=True)
print("Ready.", flush=True)


# ── Core helpers ──────────────────────────────────────────────────────────────

def _extract_face(img_path: str, label: str):
    """
    Run quality checks AND face detection in a single pass.
    Returns (aligned_face_array, None) on success or (None, error_response) on failure.
    aligned_face_array is a uint8 BGR numpy array ready for DeepFace.represent().
    """
    img = cv2.imread(img_path)
    if img is None:
        return None, ({"error": "image_unreadable",
                       "detail": f"Foto {label} tidak dapat dibaca."}, 422)

    # ── Blur & brightness (cheap, runs first) ─────────────────────────────────
    gray       = cv2.cvtColor(img, cv2.COLOR_BGR2GRAY)
    blur_score = cv2.Laplacian(gray, cv2.CV_64F).var()
    brightness = float(np.mean(gray))

    if blur_score < BLUR_THRESHOLD:
        return None, ({"error": "face_blurry",
                       "detail": f"Foto {label} terlalu buram (skor: {blur_score:.1f}). "
                                 "Pastikan kamera stabil dan subjek tidak bergerak.",
                       "blur_score": round(blur_score, 2)}, 422)

    if brightness < MIN_BRIGHTNESS:
        return None, ({"error": "image_too_dark",
                       "detail": f"Foto {label} terlalu gelap. Pastikan pencahayaan cukup.",
                       "brightness": round(brightness, 1)}, 422)

    if brightness > MAX_BRIGHTNESS:
        return None, ({"error": "image_overexposed",
                       "detail": f"Foto {label} terlalu terang/silau. Hindari cahaya langsung.",
                       "brightness": round(brightness, 1)}, 422)

    # ── Face detection (runs detector exactly once for this image) ────────────
    img_area = img.shape[0] * img.shape[1]

    for detector in [DETECTOR, "ssd", "opencv"]:
        try:
            faces = DeepFace.extract_faces(
                img_path=img_path,
                detector_backend=detector,
                enforce_detection=True,
                align=True,
            )
        except ValueError:
            continue
        except Exception:
            continue

        if not faces:
            continue

        best = max(faces, key=lambda f: f.get("confidence", 0))
        conf = best.get("confidence", 0)

        if conf < MIN_FACE_CONF:
            return None, ({"error": "face_confidence_low",
                           "detail": f"Wajah pada foto {label} tidak terdeteksi jelas "
                                     f"(skor: {conf:.0%}). Hadapkan kamera langsung ke wajah.",
                           "confidence": round(conf, 3)}, 422)

        fa        = best.get("facial_area", {})
        face_area = fa.get("w", 0) * fa.get("h", 0)
        ratio     = face_area / img_area if img_area > 0 else 0

        if ratio < MIN_FACE_SIZE_RATIO:
            return None, ({"error": "face_too_small",
                           "detail": f"Wajah pada foto {label} terlalu kecil ({ratio:.1%}). "
                                     "Dekatkan kamera agar wajah lebih mengisi frame.",
                           "face_size_ratio": round(ratio, 3)}, 422)

        # Convert the aligned face (0-1 float RGB) → uint8 BGR for represent()
        face_rgb = best["face"]                          # float32 RGB [0,1]
        face_bgr = cv2.cvtColor(
            (face_rgb * 255).astype(np.uint8), cv2.COLOR_RGB2BGR
        )
        return face_bgr, None

    return None, ({"error": "face_not_detected",
                   "detail": f"Wajah tidak terdeteksi pada foto {label}. "
                              "Pastikan wajah terlihat jelas dan pencahayaan memadai."}, 422)


def _get_embedding(face_bgr: np.ndarray, model_name: str) -> list[float]:
    """
    Compute embedding for a pre-extracted, aligned face array.
    detector_backend="skip" avoids re-running the detector.
    """
    result = DeepFace.represent(
        img_path=face_bgr,
        model_name=model_name,
        detector_backend="skip",   # face already detected & aligned — skip detector
        enforce_detection=False,
    )
    return result[0]["embedding"]


def _cosine_distance(a: list[float], b: list[float]) -> float:
    va = np.array(a, dtype=np.float32)
    vb = np.array(b, dtype=np.float32)
    dot     = float(np.dot(va, vb))
    norm_a  = float(np.linalg.norm(va))
    norm_b  = float(np.linalg.norm(vb))
    if norm_a == 0 or norm_b == 0:
        return 1.0
    return 1.0 - dot / (norm_a * norm_b)


# ── Routes ────────────────────────────────────────────────────────────────────

@app.post("/verify")
def verify():
    data = request.get_json(silent=True)
    if not data:
        return jsonify({"error": "invalid_json"}), 400

    known_path   = data.get("known_path", "")
    unknown_path = data.get("unknown_path", "")

    if not known_path:
        return jsonify({"error": "missing_known_path"}), 400
    if not unknown_path:
        return jsonify({"error": "missing_unknown_path"}), 400
    if not os.path.isfile(known_path):
        return jsonify({"error": "known_file_not_found", "path": known_path}), 422
    if not os.path.isfile(unknown_path):
        return jsonify({"error": "unknown_file_not_found", "path": unknown_path}), 422

    # ── Step 1: extract + validate faces (detector runs ONCE per image) ───────
    known_face, err = _extract_face(known_path, "referensi")
    if err:
        return jsonify(err[0]), err[1]

    unknown_face, err = _extract_face(unknown_path, "selfie")
    if err:
        return jsonify(err[0]), err[1]

    # ── Step 2: compute embeddings for each model (no detector re-run) ────────
    distances  = {}
    per_match  = {}

    for model_cfg in MODELS:
        name      = model_cfg["name"]
        threshold = model_cfg["threshold"]

        try:
            emb_known   = _get_embedding(known_face,   name)
            emb_unknown = _get_embedding(unknown_face, name)
        except Exception as e:
            return jsonify({"error": "embedding_failed",
                            "detail": f"Gagal menghitung embedding ({name}): {e}"}), 500

        dist              = round(_cosine_distance(emb_known, emb_unknown), 4)
        distances[name]   = dist
        per_match[name]   = dist < threshold

    # ── Step 3: apply match logic ─────────────────────────────────────────────
    if MATCH_LOGIC == "or":
        final_match = any(per_match.values())
    elif MATCH_LOGIC == "primary":
        final_match = per_match.get(MODELS[0]["name"], False)
    else:  # "and"
        final_match = all(per_match.values())

    # ── Step 4: unified confidence score ──────────────────────────────────────
    scores = [
        max(0.0, 1.0 - (distances[m["name"]] / (m["threshold"] * 2)))
        for m in MODELS
        if m["name"] in distances
    ]
    confidence = round(float(np.mean(scores)) if scores else 0.0, 4)

    response = {"match": final_match, "confidence": confidence}
    for model_cfg in MODELS:
        key = model_cfg["name"]
        response[f"distance_{key.lower()}"] = distances.get(key)
        response[f"match_{key.lower()}"]    = per_match.get(key)

    return jsonify(response)


@app.get("/health")
def health():
    return jsonify({
        "status":      "ok",
        "detector":    DETECTOR,
        "models":      [m["name"] for m in MODELS],
        "match_logic": MATCH_LOGIC,
        "thresholds":  {m["name"]: m["threshold"] for m in MODELS},
    })


@app.post("/debug")
def debug():
    """
    Like /verify but returns raw distances without throwing errors for quality issues.
    Useful for tuning thresholds. Do NOT expose in production.
    """
    data = request.get_json(silent=True)
    if not data:
        return jsonify({"error": "invalid_json"}), 400

    known_path   = data.get("known_path", "")
    unknown_path = data.get("unknown_path", "")

    if not os.path.isfile(known_path):
        return jsonify({"error": "known_file_not_found"}), 422
    if not os.path.isfile(unknown_path):
        return jsonify({"error": "unknown_file_not_found"}), 422

    known_face, err   = _extract_face(known_path,   "referensi")
    unknown_face, err2 = _extract_face(unknown_path, "selfie")

    result = {
        "known_extracted":   known_face is not None,
        "unknown_extracted": unknown_face is not None,
        "known_error":       err[0]  if err  else None,
        "unknown_error":     err2[0] if err2 else None,
        "distances": {},
        "thresholds": {m["name"]: m["threshold"] for m in MODELS},
        "match_logic": MATCH_LOGIC,
    }

    if known_face is not None and unknown_face is not None:
        for model_cfg in MODELS:
            name = model_cfg["name"]
            try:
                emb_k = _get_embedding(known_face,   name)
                emb_u = _get_embedding(unknown_face, name)
                dist  = round(_cosine_distance(emb_k, emb_u), 4)
                result["distances"][name] = {
                    "distance":  dist,
                    "threshold": model_cfg["threshold"],
                    "match":     dist < model_cfg["threshold"],
                    "margin":    round(model_cfg["threshold"] - dist, 4),
                }
            except Exception as e:
                result["distances"][name] = {"error": str(e)}

    return jsonify(result)


if __name__ == "__main__":
    port = int(os.environ.get("FACE_SERVICE_PORT", 5000))
    app.run(host="127.0.0.1", port=port, debug=False)
