<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Kualitas Karet</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            font-size: 12px;
            line-height: 1.4;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #374151;
            padding-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            color: #374151;
            font-size: 24px;
        }

        .header h2 {
            margin: 5px 0;
            color: #6b7280;
            font-size: 16px;
            font-weight: normal;
        }

        .info-section {
            margin-bottom: 20px;
            background-color: #f9fafb;
            padding: 15px;
            border-radius: 5px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .info-item {
            margin-bottom: 8px;
        }

        .info-label {
            font-weight: bold;
            color: #374151;
            display: inline-block;
            width: 120px;
        }

        .statistics {
            margin-bottom: 30px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }

        .stat-card {
            background-color: #f3f4f6;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
        }

        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #374151;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #6b7280;
            font-size: 11px;
        }

        .table-container {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #d1d5db;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f3f4f6;
            font-weight: bold;
            color: #374151;
            font-size: 11px;
        }

        td {
            font-size: 10px;
        }

        .quality-badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
            text-align: center;
            display: inline-block;
            min-width: 40px;
        }

        .quality-baik {
            background-color: #dcfce7;
            color: #166534;
        }

        .quality-sedang {
            background-color: #fef3c7;
            color: #d97706;
        }

        .quality-buruk {
            background-color: #fee2e2;
            color: #dc2626;
        }

        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #d1d5db;
            text-align: center;
            color: #6b7280;
            font-size: 10px;
        }

        .page-break {
            page-break-before: always;
        }

        @media print {
            body {
                margin: 0;
                padding: 15px;
            }

            .page-break {
                page-break-before: always;
            }
        }
    </style>
</head>

<body>
    <!-- Header -->
    <div class="header">
        <h1>LAPORAN KUALITAS KARET FILTER MOTOR</h1>
        <h2>Sistem Pengambilan Keputusan Menggunakan Decision Tree</h2>
        <p style="margin: 10px 0; color: #6b7280;">
            Periode: {{ \Carbon\Carbon::parse($tanggalMulai)->format('d/m/Y') }} -
            {{ \Carbon\Carbon::parse($tanggalSelesai)->format('d/m/Y') }}
        </p>
    </div>

    <!-- Informasi Laporan -->
    <div class="info-section">
        <h3 style="margin-top: 0; color: #374151;">Informasi Laporan</h3>
        <div class="info-grid">
            <div>
                <div class="info-item">
                    <span class="info-label">Tanggal Cetak:</span>
                    {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}
                </div>
                <div class="info-item">
                    <span class="info-label">Total Data:</span>
                    {{ $statistik['total'] }} record
                </div>
                <div class="info-item">
                    <span class="info-label">Periode:</span>
                    {{ \Carbon\Carbon::parse($tanggalMulai)->format('d/m/Y') }} -
                    {{ \Carbon\Carbon::parse($tanggalSelesai)->format('d/m/Y') }}
                </div>
            </div>
            <div>
                <div class="info-item">
                    <span class="info-label">Kualitas Baik:</span>
                    {{ $statistik['baik'] }} data
                    ({{ $statistik['total'] > 0 ? number_format(($statistik['baik'] / $statistik['total']) * 100, 1) : 0 }}%)
                </div>
                <div class="info-item">
                    <span class="info-label">Kualitas Sedang:</span>
                    {{ $statistik['sedang'] }} data
                    ({{ $statistik['total'] > 0 ? number_format(($statistik['sedang'] / $statistik['total']) * 100, 1) : 0 }}%)
                </div>
                <div class="info-item">
                    <span class="info-label">Kualitas Buruk:</span>
                    {{ $statistik['buruk'] }} data
                    ({{ $statistik['total'] > 0 ? number_format(($statistik['buruk'] / $statistik['total']) * 100, 1) : 0 }}%)
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik -->
    <div class="statistics">
        <h3 style="color: #374151; margin-bottom: 15px;">Ringkasan Statistik</h3>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">{{ $statistik['total'] }}</div>
                <div class="stat-label">TOTAL DATA</div>
            </div>
            <div class="stat-card" style="background-color: #dcfce7;">
                <div class="stat-number" style="color: #166534;">{{ $statistik['baik'] }}</div>
                <div class="stat-label" style="color: #166534;">KUALITAS BAIK</div>
            </div>
            <div class="stat-card" style="background-color: #fef3c7;">
                <div class="stat-number" style="color: #d97706;">{{ $statistik['sedang'] }}</div>
                <div class="stat-label" style="color: #d97706;">KUALITAS SEDANG</div>
            </div>
            <div class="stat-card" style="background-color: #fee2e2;">
                <div class="stat-number" style="color: #dc2626;">{{ $statistik['buruk'] }}</div>
                <div class="stat-label" style="color: #dc2626;">KUALITAS BURUK</div>
            </div>
        </div>
    </div>

    <!-- Tabel Data -->
    <div class="table-container">
        <h3 style="color: #374151; margin-bottom: 15px;">Detail Data Kualitas Karet</h3>

        @if ($dataLaporan->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Batch</th>
                        <th>Elastisitas (%)</th>
                        <th>Ketebalan (mm)</th>
                        <th>Kekuatan Tarik (MPa)</th>
                        <th>Ketahanan Suhu (°C)</th>
                        <th>Kadar Air (%)</th>
                        <th>Hasil Kualitas</th>
                        <th>Akurasi (%)</th>
                        <th>Operator</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($dataLaporan as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->kode_batch }}</td>
                            <td>{{ number_format($item->elastisitas, 1) }}</td>
                            <td>{{ number_format($item->ketebalan, 1) }}</td>
                            <td>{{ number_format($item->kekuatan_tarik, 1) }}</td>
                            <td>{{ number_format($item->ketahanan_suhu, 0) }}</td>
                            <td>{{ number_format($item->kadar_air, 1) }}</td>
                            <td>
                                <span class="quality-badge quality-{{ strtolower($item->hasil_kualitas) }}">
                                    {{ $item->hasil_kualitas }}
                                </span>
                            </td>
                            <td>{{ number_format($item->akurasi_prediksi, 1) }}</td>
                            <td>{{ $item->user->nama }}</td>
                            <td>{{ $item->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div style="text-align: center; padding: 40px; background-color: #f9fafb; border-radius: 5px;">
                <p style="color: #6b7280; font-size: 14px; margin: 0;">Tidak ada data yang sesuai dengan kriteria yang
                    dipilih</p>
            </div>
        @endif
    </div>

    <!-- Algoritma Decision Tree -->
    <div style="margin-top: 30px; page-break-before: always;">
        <h3 style="color: #374151; margin-bottom: 15px;">Algoritma Decision Tree yang Digunakan</h3>
        <div style="background-color: #f9fafb; padding: 15px; border-radius: 5px;">
            <h4 style="margin-top: 0; color: #374151;">Parameter dan Bobot:</h4>
            <ul style="margin: 10px 0; padding-left: 20px;">
                <li><strong>Elastisitas (25%):</strong> ≥80% = Sangat Baik, ≥60% = Baik, <60%=Kurang</li>
                <li><strong>Kekuatan Tarik (25%):</strong> ≥20 MPa = Sangat Baik, ≥15 MPa = Baik, <15 MPa=Kurang</li>
                <li><strong>Ketahanan Suhu (20%):</strong> ≥150°C = Sangat Baik, ≥100°C = Baik, <100°C=Kurang</li>
                <li><strong>Ketebalan (15%):</strong> 5-15mm = Optimal, ≥3mm = Acceptable, <3mm=Terlalu Tipis</li>
                <li><strong>Kadar Air (15%):</strong> ≤5% = Sangat Baik, ≤10% = Baik, >10% = Kurang (semakin rendah
                    semakin baik)</li>
            </ul>

            <h4 style="color: #374151;">Klasifikasi Hasil:</h4>
            <ul style="margin: 10px 0; padding-left: 20px;">
                <li><strong>Baik:</strong> Skor total ≥80 poin</li>
                <li><strong>Sedang:</strong> Skor total 60-79 poin</li>
                <li><strong>Buruk:</strong> Skor total <60 poin</li>
            </ul>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p><strong>Sistem Pengambilan Keputusan Kualitas Karet Filter Motor</strong></p>
        <p>Laporan ini dibuat secara otomatis oleh sistem pada {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</p>
        <p style="margin-top: 10px;">
            <em>Dokumen ini merupakan hasil analisis menggunakan algoritma Decision Tree untuk klasifikasi kualitas
                karet</em>
        </p>
    </div>
</body>

</html>
