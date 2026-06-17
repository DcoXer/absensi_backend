<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttendanceController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $date = $request->filled('date') ? $request->date : today()->toDateString();

        $attendances = Attendance::with(['user', 'officeLocation'])
            ->whereDate('created_at', $date)
            ->when($request->filled('search'), fn ($q) => $q->whereHas(
                'user',
                fn ($q) => $q->where('name', 'like', "%{$request->search}%")
            ))
            ->orderBy('created_at')
            ->paginate(30)
            ->withQueryString();

        if ($request->ajax()) {
            return response()->json([
                'html'  => view('admin.attendance._table', compact('attendances', 'date'))->render(),
                'total' => $attendances->total(),
            ]);
        }

        return view('admin.attendance.index', compact('attendances', 'date'));
    }

    public function export(Request $request): StreamedResponse
    {
        $date   = $request->filled('date') ? $request->date : today()->toDateString();
        $search = $request->filled('search') ? $request->search : null;

        $rows = Attendance::with(['user', 'officeLocation'])
            ->whereDate('created_at', $date)
            ->when($search, fn ($q) => $q->whereHas(
                'user',
                fn ($q) => $q->where('name', 'like', "%{$search}%")
            ))
            ->orderBy('created_at')
            ->get();

        $filename = 'absensi-' . $date . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');

            fputcsv($out, ['Nama', 'ID Karyawan', 'Email', 'Tipe', 'Waktu', 'Lokasi', 'Wajah Terverifikasi', 'GPS Terverifikasi', 'Catatan']);

            foreach ($rows as $row) {
                fputcsv($out, [
                    $row->user->name,
                    $row->user->employee_id,
                    $row->user->email,
                    $row->type === 'check_in' ? 'Check In' : 'Check Out',
                    $row->created_at->format('H:i:s'),
                    $row->officeLocation->name ?? '',
                    $row->is_face_verified ? 'Ya' : 'Tidak',
                    $row->is_location_verified ? 'Ya' : 'Tidak',
                    $row->notes ?? '',
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
