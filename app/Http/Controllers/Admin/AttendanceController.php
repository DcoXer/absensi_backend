<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $month = (int) $request->get('month', now()->month);
        $year = (int) $request->get('year', now()->year);

        // Clamp to current month max
        $currentPeriod = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        if ($currentPeriod->gt(now()->startOfMonth())) {
            $currentPeriod = now()->startOfMonth();
            $month = $currentPeriod->month;
            $year = $currentPeriod->year;
        }

        $daysInMonth = $currentPeriod->daysInMonth;
        $search = $request->filled('search') ? $request->search : null;

        $attendances = Attendance::with('user', 'officeLocation')
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->when($search, fn ($q) => $q->whereHas('user', fn ($q) => $q->where('name', 'like', "%{$search}%")))
            ->orderBy('created_at')
            ->get();

        // Build grid: user_id → day → { check_in, check_out }
        $grid = [];
        $usersMap = [];

        foreach ($attendances as $record) {
            $uid = $record->user_id;
            $day = $record->created_at->day;

            if (! isset($usersMap[$uid])) {
                $usersMap[$uid] = $record->user;
                $grid[$uid] = [];
            }

            if (! isset($grid[$uid][$day])) {
                $grid[$uid][$day] = ['check_in' => null, 'check_out' => null];
            }

            if ($record->type === 'check_in' && $grid[$uid][$day]['check_in'] === null) {
                $grid[$uid][$day]['check_in'] = $record;
            } elseif ($record->type === 'check_out' && $grid[$uid][$day]['check_out'] === null) {
                $grid[$uid][$day]['check_out'] = $record;
            }
        }

        // Sort users by name
        uasort($usersMap, fn ($a, $b) => strcmp($a->name, $b->name));

        $prevPeriod = $currentPeriod->copy()->subMonth();
        $nextPeriod = $currentPeriod->copy()->addMonth();
        $isCurrentMonth = $currentPeriod->isSameMonth(now());

        // Stats
        $totalEmployees = count($usersMap);
        $totalCheckIn = $attendances->where('type', 'check_in')->count();
        $totalLate = $attendances->where('type', 'check_in')->where('is_late', true)->count();

        return view('admin.attendance.index', compact(
            'grid', 'usersMap', 'currentPeriod', 'daysInMonth',
            'month', 'year', 'prevPeriod', 'nextPeriod', 'isCurrentMonth',
            'search', 'totalEmployees', 'totalCheckIn', 'totalLate'
        ));
    }

    public function export(Request $request): StreamedResponse
    {
        $month = (int) $request->get('month', now()->month);
        $year = (int) $request->get('year', now()->year);
        $search = $request->filled('search') ? $request->search : null;

        $period = Carbon::createFromDate($year, $month, 1);
        $daysInMonth = $period->daysInMonth;

        $attendances = Attendance::with(['user', 'user.jabatanPosition'])
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->when($search, fn ($q) => $q->whereHas('user', fn ($q) => $q->where('name', 'like', "%{$search}%")))
            ->orderBy('created_at')
            ->get();

        $grid = [];
        $usersMap = [];

        foreach ($attendances as $record) {
            $uid = $record->user_id;
            $day = $record->created_at->day;

            if (! isset($usersMap[$uid])) {
                $usersMap[$uid] = $record->user;
                $grid[$uid] = [];
            }

            if (! isset($grid[$uid][$day])) {
                $grid[$uid][$day] = ['check_in' => null, 'check_out' => null];
            }

            if ($record->type === 'check_in' && $grid[$uid][$day]['check_in'] === null) {
                $grid[$uid][$day]['check_in'] = $record;
            } elseif ($record->type === 'check_out' && $grid[$uid][$day]['check_out'] === null) {
                $grid[$uid][$day]['check_out'] = $record;
            }
        }

        uasort($usersMap, fn ($a, $b) => strcmp($a->name, $b->name));

        // ── Build spreadsheet ──────────────────────────────────────────────
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Absensi '.Carbon::createFromDate($year, $month, 1)->translatedFormat('F Y'));

        // Column index helpers (1-based)
        $colNama = 1;  // A
        $colJabatan = 2;  // B
        $firstDay = 3;  // C onwards
        $lastDay = $firstDay + $daysInMonth - 1;
        $colHadir = $lastDay + 1;
        $colTelat = $lastDay + 2;
        $totalCols = $colTelat;

        // Helper: convert 1-based column index + row to coordinate string
        $coord = fn (int $col, int $row): string => Coordinate::stringFromColumnIndex($col).$row;
        $range = fn (int $c1, int $r1, int $c2, int $r2): string => Coordinate::stringFromColumnIndex($c1).$r1.':'.Coordinate::stringFromColumnIndex($c2).$r2;

        // ── Row 1: Title ───────────────────────────────────────────────────
        $titleText = 'Rekap Absensi — '.Carbon::createFromDate($year, $month, 1)->translatedFormat('F Y');
        $sheet->setCellValue($coord(1, 1), $titleText);
        $sheet->mergeCells($range(1, 1, $totalCols, 1));
        $sheet->getStyle($range(1, 1, $totalCols, 1))->applyFromArray([
            'font' => ['bold' => true, 'size' => 13, 'color' => ['argb' => 'FFFFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF4F46E5']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(28);

        // ── Row 2: Column headers ──────────────────────────────────────────
        $headerRow = 2;
        $sheet->setCellValue($coord($colNama, $headerRow), 'Nama Karyawan');
        $sheet->setCellValue($coord($colJabatan, $headerRow), 'Jabatan');

        for ($d = 1; $d <= $daysInMonth; $d++) {
            $date = Carbon::createFromDate($year, $month, $d);
            $colIdx = $firstDay + $d - 1;
            $dayName = $date->format('D');
            $sheet->setCellValue($coord($colIdx, $headerRow), $d."\n".$dayName);
        }

        $sheet->setCellValue($coord($colHadir, $headerRow), "Total\nHadir");
        $sheet->setCellValue($coord($colTelat, $headerRow), "Total\nTelat");

        // Header style
        $sheet->getStyle($range(1, $headerRow, $totalCols, $headerRow))->applyFromArray([
            'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF6366F1']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFAAAAAA']]],
        ]);
        $sheet->getRowDimension($headerRow)->setRowHeight(32);

        // Weekend column tint on header
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $date = Carbon::createFromDate($year, $month, $d);
            $colIdx = $firstDay + $d - 1;
            if ($date->isWeekend()) {
                $sheet->getStyle($coord($colIdx, $headerRow))->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('FF818CF8');
            }
        }

        // ── Data rows ──────────────────────────────────────────────────────
        $dataStartRow = 3;
        $rowIdx = $dataStartRow;

        foreach ($usersMap as $uid => $user) {
            $sheet->setCellValue($coord($colNama, $rowIdx), $user->name);
            $sheet->setCellValue($coord($colJabatan, $rowIdx), $user->jabatanPosition?->name ?? '-');

            $totalHadir = 0;
            $totalTelat = 0;

            for ($d = 1; $d <= $daysInMonth; $d++) {
                $date = Carbon::createFromDate($year, $month, $d);
                $colIdx = $firstDay + $d - 1;
                $checkIn = $grid[$uid][$d]['check_in'] ?? null;
                $checkOut = $grid[$uid][$d]['check_out'] ?? null;

                if ($checkIn || $checkOut) {
                    $inTime = $checkIn ? $checkIn->created_at->format('H:i') : '-';
                    $outTime = $checkOut ? $checkOut->created_at->format('H:i') : '-';
                    $isLate = $checkIn?->is_late ?? false;
                    $sheet->setCellValue($coord($colIdx, $rowIdx), $inTime.($isLate ? ' (T)' : '')."\n".$outTime);

                    $bgColor = $isLate ? 'FFFEE2E2' : 'FFD1FAE5';
                    $fgColor = $isLate ? 'FFB91C1C' : 'FF065F46';
                    $sheet->getStyle($coord($colIdx, $rowIdx))->applyFromArray([
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => $bgColor]],
                        'font' => ['color' => ['argb' => $fgColor], 'size' => 8],
                    ]);

                    if ($checkIn) {
                        $totalHadir++;
                        if ($isLate) {
                            $totalTelat++;
                        }
                    }
                } elseif ($date->isWeekend()) {
                    $sheet->getStyle($coord($colIdx, $rowIdx))->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setARGB('FFF1F5F9');
                }
            }

            // Total columns
            $sheet->setCellValue($coord($colHadir, $rowIdx), $totalHadir);
            $sheet->setCellValue($coord($colTelat, $rowIdx), $totalTelat);

            $sheet->getStyle($coord($colHadir, $rowIdx))->applyFromArray([
                'font' => ['bold' => true, 'color' => ['argb' => 'FF1D4ED8']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFDBEAFE']],
            ]);
            $sheet->getStyle($coord($colTelat, $rowIdx))->applyFromArray([
                'font' => ['bold' => true, 'color' => ['argb' => $totalTelat > 0 ? 'FFB91C1C' : 'FF374151']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => $totalTelat > 0 ? 'FFFEE2E2' : 'FFF9FAFB']],
            ]);

            // Row-level style
            $sheet->getStyle($range(1, $rowIdx, $totalCols, $rowIdx))->applyFromArray([
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFE2E8F0']]],
            ]);

            // Nama & Jabatan: left-align
            $sheet->getStyle($coord($colNama, $rowIdx))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle($coord($colJabatan, $rowIdx))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

            // Zebra stripe for unfilled cells
            if (($rowIdx - $dataStartRow) % 2 === 1) {
                for ($c = 1; $c <= $totalCols; $c++) {
                    $fill = $sheet->getStyle($coord($c, $rowIdx))->getFill();
                    if ($fill->getFillType() === Fill::FILL_NONE) {
                        $fill->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFFAFAFA');
                    }
                }
            }

            $sheet->getRowDimension($rowIdx)->setRowHeight(30);
            $rowIdx++;
        }

        // ── Column widths ──────────────────────────────────────────────────
        $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($colNama))->setWidth(24);
        $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($colJabatan))->setWidth(18);
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($firstDay + $d - 1))->setWidth(9);
        }
        $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($colHadir))->setWidth(9);
        $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($colTelat))->setWidth(9);

        // ── Freeze panes: keep Nama + Jabatan visible while scrolling ──────
        $sheet->freezePane($coord($firstDay, $headerRow + 1));

        // ── Output ─────────────────────────────────────────────────────────
        $filename = 'absensi-'.sprintf('%04d-%02d', $year, $month).'.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }
}
