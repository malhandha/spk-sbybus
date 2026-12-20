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

        if (ob_get_length()) {
            ob_end_clean();
        }

        $filename = 'Laporan-TOPSIS-' . $run->id . '.xls';

        $rowsHtml = '';
        foreach ($data['results'] as $result) {
            $busCode = e($result->bus_code_snapshot);
            $pref = number_format((float) $result->preference_value, 8, '.', '');
            $category = e($result->maintenance_category ?? '-');

            $rowsHtml .= "
                <tr>
                    <td style=\"text-align:center;\">{$result->ranking}</td>
                    <td>{$busCode}</td>
                    <td style=\"mso-number-format:'0\\.00000000';\">{$pref}</td>
                    <td>{$category}</td>
                </tr>";
        }

        $calculatedAt = e($run->calculated_at?->format('d-m-Y H:i:s') ?? '-');

        $html = "
        <html xmlns:x=\"urn:schemas-microsoft-com:office:excel\">
        <head>
            <meta charset=\"UTF-8\">
        </head>
        <body>
            <table border=\"1\" cellspacing=\"0\" cellpadding=\"6\">
                <tr>
                    <td colspan=\"6\" style=\"background:#1D4ED8;color:#FFFFFF;font-size:16px;font-weight:bold;text-align:center;\">
                        LAPORAN HASIL PERHITUNGAN SPK SUROBOYO BUS
                    </td>
                </tr>
                <tr>
                    <td colspan=\"6\" style=\"color:#64748B;font-style:italic;text-align:center;\">
                        Sistem Pendukung Keputusan Prioritas Perawatan Armada
                    </td>
                </tr>
                <tr><td colspan=\"6\"></td></tr>
                <tr><td style=\"font-weight:bold;\">Nama Sesi</td><td colspan=\"5\">" . e($data['sessionName']) . "</td></tr>
                <tr><td style=\"font-weight:bold;\">Operator</td><td colspan=\"5\">" . e($data['operatorName']) . "</td></tr>
                <tr><td style=\"font-weight:bold;\">Rute</td><td colspan=\"5\">" . e($data['routeName']) . "</td></tr>
                <tr><td style=\"font-weight:bold;\">Tipe Kendaraan</td><td colspan=\"5\">" . e($run->vehicle_type) . "</td></tr>
                <tr><td style=\"font-weight:bold;\">Profil AHP</td><td colspan=\"5\">" . e($data['profileName']) . "</td></tr>
                <tr><td style=\"font-weight:bold;\">Consistency Ratio</td><td colspan=\"5\">" . e($run->consistency_ratio) . "</td></tr>
                <tr><td style=\"font-weight:bold;\">Status Perhitungan</td><td colspan=\"5\">" . e($run->calculation_status) . "</td></tr>
                <tr><td style=\"font-weight:bold;\">Tanggal Perhitungan</td><td colspan=\"5\">{$calculatedAt}</td></tr>
                <tr><td colspan=\"6\"></td></tr>
                <tr>
                    <th style=\"background:#2563EB;color:#FFFFFF;font-weight:bold;text-align:center;\">Ranking</th>
                    <th style=\"background:#2563EB;color:#FFFFFF;font-weight:bold;text-align:center;\">Kode Bus</th>
                    <th style=\"background:#2563EB;color:#FFFFFF;font-weight:bold;text-align:center;\">Nilai Preferensi</th>
                    <th style=\"background:#2563EB;color:#FFFFFF;font-weight:bold;text-align:center;\">Kategori Perawatan</th>
                </tr>
                {$rowsHtml}
            </table>
        </body>
        </html>";

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Expires' => '0',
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
