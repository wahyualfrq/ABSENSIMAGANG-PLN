<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peserta Magang PLN UID S2JB</title>
    <style>
        @page {
            margin: 18px 25px 25px 25px;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 9px;
            color: #1e293b;
            margin: 0;
            padding: 0;
        }

        /* Top & Bottom Accent Stripes */
        .corner-accent-top {
            position: absolute;
            top: -18px;
            right: -25px;
            width: 120px;
            height: 25px;
        }
        .corner-accent-bottom {
            position: absolute;
            bottom: -25px;
            right: -25px;
            width: 120px;
            height: 25px;
        }

        /* Kop Header Table */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }
        .header-left {
            width: 70%;
            vertical-align: middle;
        }
        .header-right {
            width: 30%;
            vertical-align: middle;
            text-align: right;
            font-size: 8px;
            color: #334155;
            line-height: 1.4;
        }
        .company-title {
            font-size: 15px;
            font-weight: bold;
            color: #00478F;
            letter-spacing: -0.2px;
        }
        .company-subtitle {
            font-size: 10px;
            font-weight: bold;
            color: #1e293b;
            margin-top: 1px;
        }
        .company-address {
            font-size: 8px;
            color: #64748b;
            margin-top: 1px;
        }
        .header-divider {
            width: 100%;
            height: 2px;
            background-color: #00478F;
            margin-bottom: 12px;
        }

        /* Report Title Section */
        .title-section {
            text-align: center;
            margin-bottom: 14px;
        }
        .main-title {
            font-size: 18px;
            font-weight: 900;
            color: #00478F;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .period-title {
            font-size: 9px;
            font-weight: bold;
            color: #334155;
            margin-top: 3px;
        }
        .title-underline {
            width: 50px;
            height: 3px;
            background-color: #FACC15;
            margin: 5px auto 0 auto;
            border-radius: 2px;
        }

        /* Main Data Table */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }
        table.data-table th {
            background-color: #00478F;
            color: #ffffff;
            font-weight: bold;
            font-size: 8px;
            padding: 7px 5px;
            border: 1px solid #00366F;
            text-align: center;
            vertical-align: middle;
            line-height: 1.2;
        }
        table.data-table td {
            padding: 6px 5px;
            border: 1px solid #cbd5e1;
            font-size: 8.5px;
            vertical-align: middle;
        }
        table.data-table tr:nth-child(even) {
            background-color: #f8fafc;
        }

        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 8px;
            font-weight: bold;
            text-align: center;
        }
        .status-active {
            background-color: #E6F4EA;
            color: #16A34A;
            border: 1px solid #BBF7D0;
        }
        .status-finished {
            background-color: #F1F5F9;
            color: #475569;
            border: 1px solid #CBD5E1;
        }

        /* Colored Numbers */
        .text-green { color: #16A34A; font-weight: bold; }
        .text-orange { color: #D97706; font-weight: bold; }
        .text-red { color: #DC2626; font-weight: bold; }

        /* Footer Section */
        .footer-divider {
            width: 100%;
            height: 1px;
            background-color: #00478F;
            margin-top: 20px;
            margin-bottom: 8px;
        }
        .footer-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8px;
            color: #475569;
        }
        .footer-table td {
            vertical-align: middle;
        }
    </style>
</head>
<body>

    <!-- Header Kop Surat PLN -->
    <table class="header-table">
        <tr>
            <td class="header-left">
                <table style="width: 100%;">
                    <tr>
                        @if(!empty($logoBase64))
                            <td style="width: 55px; vertical-align: middle;">
                                <img src="{{ $logoBase64 }}" alt="PLN Logo" style="height: 48px; width: auto;">
                            </td>
                        @endif
                        <td style="vertical-align: middle; padding-left: 8px; border-left: 1.5px solid #cbd5e1;">
                            <div class="company-title">PT PLN (Persero) UID S2JB</div>
                            <div class="company-subtitle">Sistem Informasi Absensi Peserta Magang</div>
                            <div class="company-address">Jl. Jenderal Sudirman No. 123, Palembang, Sumatera Selatan</div>
                        </td>
                    </tr>
                </table>
            </td>
            <td class="header-right">
                <table style="float: right; text-align: left; font-size: 8px;">
                    <tr>
                        <td style="padding-right: 5px;">📅 <strong>Tanggal Cetak</strong></td>
                        <td>: {{ $printedDate }}</td>
                    </tr>
                    <tr>
                        <td style="padding-right: 5px;">🕒 <strong>Jam Cetak</strong></td>
                        <td>: {{ $printedTime }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="header-divider"></div>

    <!-- Judul Laporan -->
    <div class="title-section">
        <div class="main-title">LAPORAN PESERTA MAGANG</div>
        <div class="period-title">Periode Magang: {{ $periodeText }}</div>
        <div class="title-underline"></div>
    </div>

    <!-- Tabel Rekap Data Peserta -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%;">No.</th>
                <th style="width: 15%;">Nama</th>
                <th style="width: 17%;">Instansi</th>
                <th style="width: 10%;">Divisi</th>
                <th style="width: 13%;">Mentor</th>
                <th style="width: 16%;">Periode Magang</th>
                <th style="width: 6%;">Hadir<br>(Hari)</th>
                <th style="width: 5%;">Izin<br>(Hari)</th>
                <th style="width: 5%;">Sakit<br>(Hari)</th>
                <th style="width: 5%;">Alpa<br>(Hari)</th>
                <th style="width: 8%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($records as $index => $p)
                @php
                    $hadirCount = $p->attendances->whereIn('type', ['hadir', 'wfh'])->count();
                    $izinCount = $p->leaveRequests->where('request_type', 'izin')->where('status', 'approved')->count();
                    $sakitCount = $p->leaveRequests->where('request_type', 'sakit')->where('status', 'approved')->count();
                    $alpaCount = $p->attendances->where('status', 'alpa')->count();

                    $startFormatted = $p->start_date ? $p->start_date->translatedFormat('j F') : '-';
                    $endFormatted = $p->end_date ? $p->end_date->translatedFormat('j F Y') : '-';
                    $periodeDisplay = $startFormatted . ' - ' . $endFormatted;

                    $isFinished = (strtolower($p->status) === 'finished') || ($p->end_date && now()->gte($p->end_date));
                @endphp
                <tr>
                    <td style="text-align: center; font-weight: bold;">{{ $index + 1 }}</td>
                    <td style="font-weight: bold;">{{ $p->name }}</td>
                    <td>{{ $p->university->name ?? '-' }}</td>
                    <td>{{ $p->division->name ?? '-' }}</td>
                    <td>{{ $p->mentor_name ?? '-' }}</td>
                    <td style="text-align: center;">{{ $periodeDisplay }}</td>
                    <td style="text-align: center;" class="text-green">{{ $hadirCount }}</td>
                    <td style="text-align: center;" class="text-orange">{{ $izinCount }}</td>
                    <td style="text-align: center;" class="text-orange">{{ $sakitCount }}</td>
                    <td style="text-align: center;" class="text-red">{{ $alpaCount }}</td>
                    <td style="text-align: center;">
                        @if ($isFinished)
                            <span class="status-badge status-finished">● Selesai</span>
                        @else
                            <span class="status-badge status-active">● Aktif</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" style="text-align: center; padding: 20px; color: #94a3b8;">
                        Tidak ada data peserta magang yang ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Footer Document Footer -->
    <div class="footer-divider"></div>

    <table class="footer-table">
        <tr>
            <td style="width: 35%;">
                👤 <strong>Dicetak oleh:</strong><br>
                {{ $printedBy }}
            </td>
            <td style="width: 35%; text-align: center;">
                📅 <strong>Tanggal Cetak:</strong><br>
                {{ $printedDate }} {{ $printedTime }}
            </td>
            <td style="width: 30%; text-align: right;">
                📄 <strong>Halaman:</strong><br>
                1 / 1
            </td>
        </tr>
    </table>

</body>
</html>
