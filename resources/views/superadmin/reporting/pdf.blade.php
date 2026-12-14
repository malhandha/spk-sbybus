
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Laporan Hasil TOPSIS</title>

    <style>
        @page {
            margin: 35px 40px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #1e293b;
            font-size: 10px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #1d4ed8;
            padding-bottom: 14px;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0 0 5px;
            color: #1d4ed8;
            font-size: 18px;
        }

        .header p {
            margin: 0;
            color: #64748b;
            font-size: 10px;
        }

        .section-title {
            font-size: 12px;
            font-weight: bold;
            margin: 20px 0 10px;
            color: #1d4ed8;
        }

        .metadata {
            width: 100%;
            border-collapse: collapse;
        }

        .metadata td {
            padding: 6px;
            border-bottom: 1px solid #e2e8f0;
        }

        .metadata td:first-child {
            width: 180px;
            font-weight: bold;
        }

        .ranking {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .ranking th {
            background: #1d4ed8;
            color: white;
            padding: 9px 7px;
            text-align: center;
        }

        .ranking td {
            border: 1px solid #dbe3ee;
            padding: 8px 7px;
        }

        .ranking td.center {
            text-align: center;
        }

        .ranking tr:nth-child(even) {
            background: #f8fafc;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            color: #64748b;
            font-size: 9px;
        }

        .note {
            margin-top: 15px;
            padding: 10px;
            background: #eff6ff;
            border-left: 3px solid #2563eb;
            line-height: 1.5;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>LAPORAN HASIL PERHITUNGAN SPK</h2>
        <p>Sistem Pendukung Keputusan Prioritas Perawatan Armada Suroboyo Bus</p>
        <p>Metode Analytical Hierarchy Process - Technique for Order Preference by Similarity to Ideal Solution</p>
    </div>

    <div class="section-title">
        A. INFORMASI PERHITUNGAN
    </div>

    <table class="metadata">
        <tr>
            <td>Nama Sesi Penilaian</td>
            <td>{{ $sessionName }}</td>
        </tr>
        <tr>
            <td>Operator</td>
            <td>{{ $operatorName }}</td>
        </tr>
        <tr>
            <td>Rute</td>
            <td>{{ $routeName }}</td>
        </tr>
        <tr>
            <td>Tipe Kendaraan</td>
            <td>{{ $run->vehicle_type }}</td>
        </tr>
        <tr>
            <td>Profil AHP</td>
            <td>{{ $profileName }}</td>
        </tr>
        <tr>
            <td>Consistency Ratio</td>
            <td>{{ $run->consistency_ratio }}</td>
        </tr>
        <tr>
            <td>Status Perhitungan</td>
            <td>{{ $run->calculation_status }}</td>
        </tr>
        <tr>
            <td>Tanggal Perhitungan</td>
            <td>{{ $run->calculated_at?->format('d F Y H:i:s') ?? '-' }}</td>
        </tr>
    </table>

    <div class="section-title">
        B. HASIL PERANGKINGAN TOPSIS
    </div>

    <table class="ranking">
        <thead>
            <tr>
                <th width="8%">Ranking</th>
                <th width="20%">Kode Bus</th>
                <th width="25%">Nilai Preferensi</th>
                <th width="47%">Kategori Perawatan</th>
            </tr>
        </thead>

        <tbody>
            @forelse($results as $result)
                <tr>
                    <td class="center">{{ $result->ranking }}</td>
                    <td>{{ $result->bus_code_snapshot }}</td>
                    <td class="center">
                        {{ number_format((float) $result->preference_value, 8) }}
                    </td>
                    <td>{{ $result->maintenance_category ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="center">
                        Belum terdapat hasil perhitungan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="note">
        <strong>Keterangan:</strong>
        Hasil perangkingan disusun berdasarkan nilai preferensi TOPSIS.
        Ranking pertama menunjukkan alternatif armada dengan prioritas
        perawatan tertinggi dalam kelompok penilaian ini.
    </div>

    <div class="footer">
        Dokumen dihasilkan secara otomatis oleh Sistem SPK Suroboyo Bus.
        <br>
        ID Perhitungan: {{ $run->id }}
    </div>

</body>
</html>
