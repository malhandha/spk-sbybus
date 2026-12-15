<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\CalculationRun;
use App\Models\AssessmentSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportingController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $isManager = strtolower(trim($user->role->name ?? '')) === 'manager';

        $query = CalculationRun::query()
            ->with(['operator', 'route', 'profile', 'session'])
            ->withCount('results')
            ->orderByDesc('calculated_at');

        // Manager hanya melihat laporan operator miliknya.
        if ($isManager) {
            if (!$user->operator_id) {
                abort(403, 'Akun Manager belum memiliki operator.');
            }

            $query->where('operator_id', $user->operator_id);
        }

        if ($request->filled('session_id')) {
            $query->where('session_id', $request->session_id);
        }

        $reports = $query->paginate(15)->withQueryString();

        $sessionQuery = AssessmentSession::query()
            ->with(['operator', 'route'])
            ->orderByDesc('id');

        // Daftar sesi Manager juga dibatasi berdasarkan operator.
        if ($isManager) {
            $sessionQuery->where('operator_id', $user->operator_id);
        }

        $sessions = $sessionQuery->get();

        return view('superadmin.reporting.index', compact(
            'reports',
            'sessions'
        ));
    }

    /**
     * Mengambil data satu perhitungan beserta hasil ranking.
     */
    private function getReportData(CalculationRun $run): array
    {
        $user = Auth::user();

        if (strtolower(trim($user->role->name ?? '')) === 'manager') {
            if (!$user->operator_id || $run->operator_id != $user->operator_id) {
                abort(403, 'Anda tidak memiliki akses ke laporan operator ini.');
            }
        }
        
        $run->load([
            'operator',
            'route',
            'profile',
            'session',
        ]);

        $results = $run->results()
            ->orderBy('ranking')
            ->get();

        return [
            'run' => $run,
            'results' => $results,
            'operatorName' => data_get($run, 'operator.operator_name')
                ?? data_get($run, 'operator.name')
                ?? '-',
            'routeName' => data_get($run, 'route.route_code')
                ?? data_get($run, 'route.route_name')
                ?? data_get($run, 'route.name')
                ?? '-',
            'profileName' => data_get($run, 'profile.profile_name')
                ?? data_get($run, 'profile.name')
                ?? 'Profil AHP #' . $run->profile_id,
            'sessionName' => data_get($run, 'session.assessment_name')
                ?? 'Sesi #' . $run->session_id,
        ];
    }

    /**
     * Download laporan Excel.
     */
    public function exportExcel(CalculationRun $run)
    {
        $data = $this->getReportData($run);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setTitle('Hasil TOPSIS');

        // Judul laporan
        $sheet->mergeCells('A1:F1');
        $sheet->setCellValue(
            'A1',
            'LAPORAN HASIL PERHITUNGAN SPK SUROBOYO BUS'
        );

        $sheet->mergeCells('A2:F2');
        $sheet->setCellValue(
            'A2',
            'Sistem Pendukung Keputusan Prioritas Perawatan Armada'
        );

        // Informasi laporan
        $metadata = [
            ['Nama Sesi', $data['sessionName']],
            ['Operator', $data['operatorName']],
            ['Rute', $data['routeName']],
            ['Tipe Kendaraan', $run->vehicle_type],
            ['Profil AHP', $data['profileName']],
            ['Consistency Ratio', $run->consistency_ratio],
            ['Status Perhitungan', $run->calculation_status],
            [
                'Tanggal Perhitungan',
                $run->calculated_at?->format('d-m-Y H:i:s') ?? '-'
            ],
        ];

        $row = 4;

        foreach ($metadata as [$label, $value]) {
            $sheet->setCellValue('A' . $row, $label);
            $sheet->setCellValue('B' . $row, $value);
            $row++;
        }

        // Header tabel
        $headerRow = $row + 1;

        $headers = [
            'Ranking',
            'Kode Bus',
            'Nilai Preferensi',
            'Kategori Perawatan',
        ];

        foreach ($headers as $index => $header) {
            $column = chr(65 + $index);
            $sheet->setCellValue($column . $headerRow, $header);
        }

        // Data ranking
        $row = $headerRow + 1;

        foreach ($data['results'] as $result) {
            $sheet->setCellValue('A' . $row, $result->ranking);
            $sheet->setCellValue('B' . $row, $result->bus_code_snapshot);
            $sheet->setCellValue(
                'C' . $row,
                (float) $result->preference_value
            );
            $sheet->setCellValue(
                'D' . $row,
                $result->maintenance_category ?? '-'
            );

            $row++;
        }

        // Styling judul
        $sheet->getStyle('A1:F1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 16,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1D4ED8'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
        ]);

        $sheet->getStyle('A2:F2')->applyFromArray([
            'font' => [
                'italic' => true,
                'color' => ['rgb' => '64748B'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
        ]);

        // Styling metadata
        $sheet->getStyle('A4:A' . ($headerRow - 2))
            ->getFont()->setBold(true);

        // Styling header tabel
        $sheet->getStyle("A{$headerRow}:D{$headerRow}")
            ->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '2563EB'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
            ]);

        // Format nilai preferensi
        if ($row > $headerRow + 1) {
            $sheet->getStyle('C' . ($headerRow + 1) . ':C' . ($row - 1))
                ->getNumberFormat()
                ->setFormatCode('0.00000000');
        }

        // Lebar kolom otomatis
        foreach (range('A', 'D') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $filename = 'Laporan-TOPSIS-' . $run->id . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' =>
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * Download laporan PDF.
     */
    public function exportPdf(CalculationRun $run)
    {
        $data = $this->getReportData($run);

        $pdf = Pdf::loadView(
            'superadmin.reporting.pdf',
            $data
        )->setPaper('a4', 'landscape');

        return $pdf->download('Laporan-TOPSIS-' . $run->id . '.pdf');
    }
}
