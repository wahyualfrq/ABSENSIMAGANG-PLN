<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peserta Magang PLN</title>
    <style>
        @page {
            margin: 20px 25px 30px 25px;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 8.5pt;
            color: #1e293b;
            margin: 0;
            padding: 0;
        }

        /* Kop Header Table */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }
        .header-left {
            width: 30%;
            vertical-align: middle;
        }
        .header-center {
            width: 45%;
            vertical-align: middle;
            text-align: center;
        }
        .header-right {
            width: 25%;
            vertical-align: middle;
            text-align: right;
            font-size: 8pt;
            color: #334155;
            line-height: 1.4;
        }
        .company-title {
            font-size: 14pt;
            font-weight: 900;
            color: #003B65;
            letter-spacing: -0.2px;
        }
        .company-subtitle {
            font-size: 8.5pt;
            font-weight: bold;
            color: #475569;
            margin-top: 1px;
        }
        .report-main-title {
            font-size: 13pt;
            font-weight: 900;
            color: #003B65;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .report-sub-title {
            font-size: 9.5pt;
            font-weight: bold;
            color: #003B65;
            margin-top: 2px;
        }
        .header-line {
            width: 100%;
            height: 1.5px;
            background-color: #003B65;
            margin-bottom: 12px;
        }

        /* Top Meta Summary Box */
        .meta-summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            font-size: 8.5pt;
            font-weight: bold;
            color: #1e293b;
        }
        .meta-summary-table td {
            padding: 2px 0;
        }

        /* Main Data Table */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        table.data-table th {
            background-color: #003B65;
            color: #ffffff;
            font-weight: bold;
            font-size: 8pt;
            padding: 7px 4px;
            border: 1px solid #002D4E;
            text-align: center;
            vertical-align: middle;
        }
        table.data-table td {
            padding: 6px 4px;
            border: 1px solid #cbd5e1;
            font-size: 8pt;
            vertical-align: middle;
            line-height: 1.25;
        }
        table.data-table tr:nth-child(even) {
            background-color: #f8fafc;
        }

        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 7.5pt;
            font-weight: bold;
            text-align: center;
        }
        .status-active {
            background-color: #E6F4EA;
            color: #16A34A;
            border: 1px solid #BBF7D0;
        }
        .status-finished {
            background-color: #E0E7FF;
            color: #4338CA;
            border: 1px solid #C7D2FE;
        }

        .text-center { text-align: center; }
        .text-red { color: #D93025; font-weight: bold; }

        /* Bottom Section: Summary & Signature Table */
        .bottom-section-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            page-break-inside: avoid;
        }
        .bottom-left-box {
            width: 58%;
            vertical-align: top;
        }
        .bottom-right-signature {
            width: 38%;
            vertical-align: top;
            text-align: left;
            padding-left: 20px;
            font-size: 8.5pt;
            line-height: 1.4;
        }

        /* Ringkasan Kehadiran Box */
        .attendance-summary-card {
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            padding: 10px 14px;
            background-color: #ffffff;
        }
        .summary-card-title {
            font-size: 8.5pt;
            font-weight: 900;
            color: #003B65;
            text-transform: uppercase;
            margin-bottom: 8px;
        }
        .summary-stats-table {
            width: 100%;
            border-collapse: collapse;
        }
        .summary-stats-table td {
            text-align: center;
            vertical-align: middle;
            padding: 2px 4px;
            border-right: 1px solid #e2e8f0;
        }
        .summary-stats-table td:last-child {
            border-right: none;
        }
        .stat-label {
            font-size: 7.5pt;
            font-weight: bold;
            color: #64748b;
            display: block;
        }
        .stat-val {
            font-size: 14pt;
            font-weight: 900;
            color: #003B65;
            display: block;
            margin-top: 2px;
        }

        /* Footer Section */
        .page-footer-line {
            width: 100%;
            height: 1px;
            background-color: #003B65;
            margin-top: 15px;
            margin-bottom: 6px;
        }
        .footer-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8pt;
            color: #475569;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <!-- 1. Header Kop Surat PLN -->
    <table class="header-table">
        <tr>
            <td class="header-left">
                <table style="width: 100%;">
                    <tr>
                        @if(!empty($logoBase64))
                            <td style="width: 45px; vertical-align: middle;">
                                <img src="{{ $logoBase64 }}" alt="PLN Logo" style="height: 42px; width: auto;">
                            </td>
                        @else
                            <td style="width: 45px; vertical-align: middle; font-size: 18pt; font-weight: 900; color: #003B65;">
                                ⚡ PLN
                            </td>
                        @endif
                        <td style="vertical-align: middle; padding-left: 6px;">
                            <div class="company-title">PLN</div>
                            <div class="company-subtitle">PT PLN (Persero) UID S2JB</div>
                        </td>
                    </tr>
                </table>
            </td>
            <td class="header-center">
                <div class="report-main-title">LAPORAN PESERTA MAGANG PLN</div>
                <div class="report-sub-title">PT PLN (Persero) UID S2JB</div>
            </td>
            <td class="header-right">
                <div>Dicetak oleh: <strong>Admin</strong></div>
                <div>Tanggal Cetak: <strong>{{ $printedDate }} {{ $printedTime }}</strong></div>
            </td>
        </tr>
    </table>

    <div class="header-line"></div>

    <!-- 2. Report Meta Info -->
    <table class="meta-summary-table">
        <tr>
            <td style="width: 110px;">👥 Total Peserta</td>
            <td style="width: 15px;">:</td>
            <td><strong>{{ count($records) }} peserta</strong></td>
        </tr>
        <tr>
            <td>📅 Periode</td>
            <td>:</td>
            <td><strong>{{ $periodeText }}</strong></td>
        </tr>
        <tr>
            <td>💾 Dicetak</td>
            <td>:</td>
            <td><strong>{{ $printedDate }}, {{ $printedTime }}</strong></td>
        </tr>
    </table>

    <!-- 3. Tabel Data Peserta Magang -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 16%;">Nama</th>
                <th style="width: 18%;">Instansi</th>
                <th style="width: 10%;">Divisi</th>
                <th style="width: 14%;">Mentor</th>
                <th style="width: 16%;">Periode</th>
                <th style="width: 5%;">Hadir</th>
                <th style="width: 5%;">Izin</th>
                <th style="width: 5%;">Sakit</th>
                <th style="width: 5%;">Alpa</th>
                <th style="width: 7%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @php
                $grandHadir = 0;
                $grandIzin = 0;
                $grandSakit = 0;
                $grandAlpa = 0;
            @endphp
            @forelse ($records as $index => $p)
                @php
                    $hadirCount = isset($p->hadir_count) ? $p->hadir_count : ($p->attendances ? $p->attendances->whereIn('type', ['hadir', 'wfh'])->count() : 0);
                    $izinCount = isset($p->izin_count) ? $p->izin_count : ($p->leaveRequests ? $p->leaveRequests->where('request_type', 'izin')->count() : 0);
                    $sakitCount = isset($p->sakit_count) ? $p->sakit_count : ($p->leaveRequests ? $p->leaveRequests->where('request_type', 'sakit')->count() : 0);
                    $alpaCount = isset($p->alpa_count) ? $p->alpa_count : ($p->attendances ? $p->attendances->where('status', 'alpa')->count() : 0);

                    $grandHadir += $hadirCount;
                    $grandIzin += $izinCount;
                    $grandSakit += $sakitCount;
                    $grandAlpa += $alpaCount;

                    $uniName = is_object($p->university) ? $p->university->name : (is_string($p->university) ? $p->university : '-');
                    $divName = is_object($p->division) ? $p->division->name : (is_string($p->division) ? $p->division : '-');
                    $mentorName = $p->mentor_name ?? '-';

                    $periodeDisplay = $p->date_range ?? (($p->start_date ? date('j F', strtotime($p->start_date)) : '') . ' - ' . ($p->end_date ? date('j F Y', strtotime($p->end_date)) : ''));
                    $isFinished = (strtolower($p->status) === 'finished');
                @endphp
                <tr>
                    <td class="text-center" style="font-weight: bold;">{{ $index + 1 }}</td>
                    <td style="font-weight: bold;">{{ $p->name }}</td>
                    <td>{{ $uniName }}</td>
                    <td>{{ $divName }}</td>
                    <td>{{ $mentorName }}</td>
                    <td class="text-center">{{ $periodeDisplay }}</td>
                    <td class="text-center" style="font-weight: bold;">{{ $hadirCount }}</td>
                    <td class="text-center" style="font-weight: bold;">{{ $izinCount }}</td>
                    <td class="text-center" style="font-weight: bold;">{{ $sakitCount }}</td>
                    <td class="text-center {{ $alpaCount > 0 ? 'text-red' : '' }}">{{ $alpaCount }}</td>
                    <td class="text-center">
                        @if ($isFinished)
                            <span class="status-badge status-finished">Selesai</span>
                        @else
                            <span class="status-badge status-active">Aktif</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colSpan="11" class="text-center" style="padding: 15px; color: #94a3b8;">
                        Tidak ada data peserta magang yang ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- 4. Bottom Section: Ringkasan Kehadiran & Tanda Tangan -->
    <table class="bottom-section-table">
        <tr>
            <td class="bottom-left-box">
                <div class="attendance-summary-card">
                    <div class="summary-card-title">RINGKASAN KEHADIRAN</div>
                    <table class="summary-stats-table">
                        <tr>
                            <td style="width: 20%;">
                                <span class="stat-label">👥 Total Peserta</span>
                                <span class="stat-val">{{ count($records) }}</span>
                            </td>
                            <td style="width: 20%;">
                                <span class="stat-label">✔ Total Hadir</span>
                                <span class="stat-val">{{ $grandHadir }}</span>
                            </td>
                            <td style="width: 20%;">
                                <span class="stat-label">📅 Total Izin</span>
                                <span class="stat-val">{{ $grandIzin }}</span>
                            </td>
                            <td style="width: 20%;">
                                <span class="stat-label">➕ Total Sakit</span>
                                <span class="stat-val">{{ $grandSakit }}</span>
                            </td>
                            <td style="width: 20%;">
                                <span class="stat-label">👤 Total Alpa</span>
                                <span class="stat-val">{{ $grandAlpa }}</span>
                            </td>
                        </tr>
                    </table>
                </div>
            </td>
            <td class="bottom-right-signature">
                <div>Palembang, {{ $printedDate }}</div>
                <div style="margin-top: 2px;">Mengetahui,</div>
                <div style="font-weight: bold; color: #003B65;">Pembimbing / Penanggung Jawab</div>
                <div style="font-weight: bold;">PT PLN (Persero) UID S2JB</div>

                <div style="margin-top: 35px;">( __________________________ )</div>
                <div style="margin-top: 4px;">Nama : __________________________</div>
                <div>NIP : __________________________</div>
            </td>
        </tr>
    </table>

    <!-- 5. Page Footer -->
    <div class="page-footer-line"></div>
    <table class="footer-table">
        <tr>
            <td style="width: 35%;">PT PLN (Persero) UID S2JB</td>
            <td style="width: 30%; text-align: center;">Laporan Peserta Magang</td>
            <td style="width: 35%; text-align: right;">Halaman 1 dari 1</td>
        </tr>
    </table>

</body>
</html>
