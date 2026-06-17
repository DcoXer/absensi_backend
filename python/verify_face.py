#!/usr/bin/env python3
"""
CLI face verification script (mirrors face_service.py logic).

Usage:
    python verify_face.py --known /path/to/reference.jpg --unknown /path/to/selfie.jpg

Output (stdout JSON):
    {"match": true,  "confidence": 0.87, "distance_arcface": 0.28, "distance_facenet512": 0.18}
    {"match": false, "confidence": 0.21, ...}
    {"error": "face_not_detected", "detail": "..."}
"""

import os
import sys
import warnings

os.environ["TF_CPP_MIN_LOG_LEVEL"] = "3"
os.environ["TF_ENABLE_ONEDNN_OPTS"] = "0"
warnings.filterwarnings("ignore")

import logging
logging.disable(logging.CRITICAL)
sys.stderr = open(os.devnull, "w")

import argparse
import json

import cv2
import numpy as np

try:
    from deepface import DeepFace
except ImportError:
    sys.stderr = sys.__stderr__
    print(json.dumps({"error": "deepface_not_installed", "detail": "Run: pip install deepface opencv-python"}))
    sys.exit(1)

# ── Config (must match face_service.py) ──────────────────────────────────────
MODELS = [
    {"name": "ArcFace",    "metric": "cosine", "threshold": 0.55},
    {"name": "Facenet512", "metric": "cosine", "threshold": 0.25},
]
DETECTOR_PRIORITY   = ["retinaface", "ssd", "opencv"]
BLUR_THRESHOLD      = 80
MIN_BRIGHTNESS      = 35
MAX_BRIGHTNESS      = 245
MIN_FACE_CONF       = 0.75
MIN_FACE_SIZE_RATIO = 0.05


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


DETECTOR = _best_detector()


def _quality_check(img_path: str, label: str) -> dict | None:
    """Return error dict if quality check fails, else None."""
    img = cv2.imread(img_path)
    if img is None:
        return {"error": "image_unreadable", "detail": f"Foto {label} tidak dapat dibaca."}

    gray       = cv2.cvtColor(img, cv2.COLOR_BGR2GRAY)
    blur_score = cv2.Laplacian(gray, cv2.CV_64F).var()
    brightness = float(np.mean(gray))

    if blur_score < BLUR_THRESHOLD:
        return {"error": "face_blurry", "detail": f"Foto {label} terlalu buram (skor: {blur_score:.1f})."}
    if brightness < MIN_BRIGHTNESS:
        return {"error": "image_too_dark", "detail": f"Foto {label} terlalu gelap."}
    if brightness > MAX_BRIGHTNESS:
        return {"error": "image_overexposed", "detail": f"Foto {label} terlalu terang/silau."}
    return None


def _face_check(img_path: str, label: str) -> dict | None:
    """Return error dict if face check fails, else None."""
    img = cv2.imread(img_path)
    img_area = (img.shape[0] * img.shape[1]) if img is not None else 1

    for detector in [DETECTOR, "ssd", "opencv"]:
        try:
            faces = DeepFace.extract_faces(
                img_path=img_path,
                detector_backend=detector,
                enforce_detection=True,
                align=True,
            )
            if not faces:
                continue

            best = max(faces, key=lambda f: f.get("confidence", 0))
            conf = best.get("confidence", 0)

            if conf < MIN_FACE_CONF:
                return {
                    "error": "face_confidence_low",
                    "detail": f"Wajah pada foto {label} tidak terdeteksi dengan jelas (skor: {conf:.0%}).",
                }

            fa        = best.get("facial_area", {})
            face_area = fa.get("w", 0) * fa.get("h", 0)
            ratio     = face_area / img_area if img_area > 0 else 0

            if ratio < MIN_FACE_SIZE_RATIO:
                return {
                    "error": "face_too_small",
                    "detail": f"Wajah pada foto {label} terlalu kecil ({ratio:.1%}). Dekatkan kamera.",
                }

            return None  # OK

        except ValueError:
            continue
        except Exception:
            continue

    return {"error": "face_not_detected", "detail": f"Wajah tidak terdeteksi pada foto {label}."}


def verify(known_path: str, unknown_path: str) -> dict:
    if not os.path.isfile(known_path):
        return {"error": "known_file_not_found", "path": known_path}
    if not os.path.isfile(unknown_path):
        return {"error": "unknown_file_not_found", "path": unknown_path}

    # Quality gates
    for path, label in [(known_path, "referensi"), (unknown_path, "selfie")]:
        err = _quality_check(path, label)
        if err:
            return err
        err = _face_check(path, label)
        if err:
            return err

    # Ensemble verification
    distances  = {}
    all_match  = True
    any_failed = False

    for model_cfg in MODELS:
        name      = model_cfg["name"]
        metric    = model_cfg["metric"]
        threshold = model_cfg["threshold"]

        for detector in [DETECTOR, "ssd", "opencv"]:
            try:
                result   = DeepFace.verify(
                    img1_path=known_path,
                    img2_path=unknown_path,
                    model_name=name,
                    detector_backend=detector,
                    enforce_detection=True,
                    distance_metric=metric,
                )
                dist            = float(result.get("distance", 1.0))
                distances[name] = round(dist, 4)
                if dist >= threshold:
                    all_match = False
                break
            except ValueError:
                continue
            except Exception as e:
                return {"error": "unexpected_error", "detail": str(e)}
        else:
            # All detectors failed
            any_failed = True
            all_match  = False
            distances[name] = None

    if any_failed:
        return {
            "error": "face_not_detected",
            "detail": "Wajah tidak dapat dibandingkan. Coba foto ulang.",
        }

    # Unified confidence
    scores = []
    for model_cfg in MODELS:
        dist = distances.get(model_cfg["name"])
        if dist is not None:
            scores.append(max(0.0, 1.0 - (dist / (model_cfg["threshold"] * 2))))
    confidence = round(float(np.mean(scores)) if scores else 0.0, 4)

    result = {"match": all_match, "confidence": confidence}
    for model_cfg in MODELS:
        result[f"distance_{model_cfg['name'].lower()}"] = distances.get(model_cfg["name"])

    return result


def main() -> None:
    parser = argparse.ArgumentParser(description="Verify face similarity between two photos.")
    parser.add_argument("--known",   required=True, help="Path to the reference face photo.")
    parser.add_argument("--unknown", required=True, help="Path to the selfie photo.")
    args = parser.parse_args()

    print(json.dumps(verify(args.known, args.unknown)))


if __name__ == "__main__":
    main()
