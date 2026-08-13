<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peserta Magang PLN UID S2JB</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 11px;
            color: #1e293b;
            background-color: #ffffff;
            margin: 0;
            padding: 10px;
        }

        /* Top Banner Table Header */
        .banner-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .banner-left {
            background-color: #ffffff;
            vertical-align: middle;
            padding: 10px;
        }
        .banner-center {
            background-color: #00478F;
            color: #ffffff;
            vertical-align: middle;
            padding: 12px 20px;
            text-align: center;
        }
        .banner-right {
            background-color: #00366F;
            color: #ffffff;
            vertical-align: middle;
            padding: 12px 15px;
            font-size: 10px;
            line-height: 1.5;
        }

        .title-company {
            font-size: 18px;
            font-weight: bold;
            color: #00478F;
        }
        .subtitle-company {
            font-size: 12px;
            font-weight: bold;
            color: #1e293b;
        }
        .address-company {
            font-size: 10px;
            color: #64748b;
        }

        /* Ringkasan Summary Box */
        .ringkasan-box {
            width: 100%;
            border: 1.5px solid #00478F;
            background-color: #F8FAFC;
            border-radius: 8px;
            margin-bottom: 18px;
            border-collapse: collapse;
        }
        .ringkasan-header {
            background-color: #00478F;
            color: #ffffff;
            font-weight: bold;
            font-size: 11px;
            padding: 6px 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .ringkasan-body {
            padding: 12px 16px;
        }
        .metric-table {
            width: 100%;
            border-collapse: collapse;
        }
        .metric-table td {
            padding: 6px 10px;
            font-size: 11px;
            vertical-align: middle;
        }

        /* Main Data Table */
        .excel-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .excel-table th {
            background-color: #00478F;
            color: #ffffff;
            font-weight: bold;
            font-size: 11px;
            padding: 10px 8px;
            border: 1px solid #00366F;
            text-align: center;
            vertical-align: middle;
        }
        .excel-table td {
            padding: 8px;
            border: 1px solid #cbd5e1;
            font-size: 11px;
            vertical-align: middle;
        }
        .excel-table tr:nth-child(even) {
            background-color: #F8FAFC;
        }

        /* Status Pills */
        .badge-status {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 12px;
            font-weight: bold;
            font-size: 10.5px;
        }
        .badge-active {
            background-color: #E6F4EA;
            color: #16A34A;
            border: 1px solid #BBF7D0;
        }
        .badge-finished {
            background-color: #F1F5F9;
            color: #475569;
            border: 1px solid #CBD5E1;
        }

        .text-green { color: #16A34A; font-weight: bold; }
        .text-orange { color: #D97706; font-weight: bold; }
        .text-red { color: #DC2626; font-weight: bold; }

        /* Footer Note Box */
        .footer-box {
            width: 100%;
            border: 1px solid #cbd5e1;
            background-color: #F1F5F9;
            border-radius: 8px;
            padding: 10px 15px;
            margin-top: 15px;
            border-collapse: collapse;
        }
    </style>
</head>
<body>

    <!-- Header Banner PLN Excel -->
    <table class="banner-table">
        <tr>
            <td class="banner-left" style="width: 50%;">
                <div class="title-company">PT PLN (PERSERO) UID S2JB</div>
                <div class="subtitle-company">Sistem Informasi Absensi Peserta Magang</div>
                <div class="address-company">Jl. Jenderal Sudirman No. 123, Palembang, Sumatera Selatan</div>
            </td>
            <td class="banner-center" style="width: 32%;">
                <div style="font-size: 16px; font-weight: bold; text-transform: uppercase;">LAPORAN PESERTA MAGANG</div>
                <div style="font-size: 10px; margin-top: 3px;">Periode Magang: {{ $periodeText }}</div>
            </td>
            <td class="banner-right" style="width: 18%;">
                📅 <strong>Tanggal Cetak:</strong> {{ $printedDate }}<br>
                🕒 <strong>Jam Cetak:</strong> {{ $printedTime }}
            </td>
        </tr>
    </table>

    <!-- Section Ringkasan Card Box -->
    <table class="ringkasan-box">
        <tr>
            <td class="ringkasan-header" colspan="3">RINGKASAN</td>
        </tr>
        <tr>
            <td class="ringkasan-body" colspan="3">
                <table class="metric-table">
                    <tr>
                        <td style="width: 33%;">
                            👥 <strong>Total Peserta</strong> : <strong>{{ $totalParticipants }} Orang</strong>
                        </td>
                        <td style="width: 33%;">
                            🎓 <strong>Peserta Selesai</strong> : <strong>{{ $finishedParticipants }} Orang</strong>
                        </td>
                        <td style="width: 34%;">
                            📅 <strong>Total Hari Kerja</strong> : <strong>{{ $totalWorkingDays }} Hari</strong>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            👤 <strong>Peserta Aktif</strong> : <strong>{{ $activeParticipants }} Orang</strong>
                        </td>
                        <td>
                            📊 <strong>Tingkat Kehadiran</strong> : <strong>{{ $attendancePercentage }}%</strong>
                        </td>
                        <td></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Table Rekap Peserta -->
    <table class="excel-table">
        <thead>
            <tr>
                <th style="width: 40px;">No.</th>
                <th>Nama</th>
                <th>Instansi</th>
                <th>Divisi</th>
                <th>Mentor</th>
                <th>Periode Magang</th>
                <th style="width: 90px;">Hadir (Hari)</th>
                <th style="width: 80px;">Izin (Hari)</th>
                <th style="width: 80px;">Sakit (Hari)</th>
                <th style="width: 80px;">Alpa (Hari)</th>
                <th style="width: 100px;">Status</th>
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
                            <span class="badge-status badge-finished">● Selesai</span>
                        @else
                            <span class="badge-status badge-active">● Aktif</span>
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

    <!-- Footer Note Box -->
    <table class="footer-box">
        <tr>
            <td style="width: 70%; font-size: 10px; color: #475569;">
                📄 <strong>Catatan:</strong><br>
                Data pada laporan ini bersumber dari sistem informasi absensi peserta magang PLN S2JB.
            </td>
            <td style="width: 30%; text-align: right; font-size: 10px; color: #475569;">
                <strong>Dicetak oleh:</strong><br>
                {{ $printedBy }}
            </td>
        </tr>
    </table>

</body>
</html>
