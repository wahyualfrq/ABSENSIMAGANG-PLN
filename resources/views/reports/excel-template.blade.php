<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peserta Magang PLN</title>
    <style>
        body {
            font-family: 'Calibri', 'Arial', sans-serif;
            font-size: 11pt;
            color: #1e293b;
            margin: 0;
            padding: 10px;
        }

        .title-main {
            font-size: 16pt;
            font-weight: bold;
            color: #003B65;
            text-align: center;
        }
        .title-sub {
            font-size: 12pt;
            font-weight: bold;
            color: #003B65;
            text-align: center;
        }

        /* Meta Information Table */
        .meta-table {
            margin-bottom: 12px;
            font-size: 11pt;
            font-weight: bold;
        }

        /* Data Table */
        .excel-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 20px;
        }
        .excel-table th {
            background-color: #003B65;
            color: #ffffff;
            font-weight: bold;
            font-size: 11pt;
            padding: 8px;
            border: 1px solid #002D4E;
            text-align: center;
            vertical-align: middle;
        }
        .excel-table td {
            padding: 7px 8px;
            border: 1px solid #cbd5e1;
            font-size: 11pt;
            vertical-align: middle;
        }

        /* Status Pills */
        .status-active {
            color: #16A34A;
            font-weight: bold;
            background-color: #E6F4EA;
        }
        .status-finished {
            color: #4338CA;
            font-weight: bold;
            background-color: #E0E7FF;
        }

        .text-center { text-align: center; }
        .text-red { color: #D93025; font-weight: bold; }

        /* Summary Footer Table */
        .summary-table {
            width: 60%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .summary-table th {
            background-color: #E2E8F0;
            color: #1E293B;
            font-weight: bold;
            font-size: 10.5pt;
            padding: 6px;
            border: 1px solid #CBD5E1;
            text-align: center;
        }
        .summary-table td {
            font-size: 14pt;
            font-weight: bold;
            color: #003B65;
            padding: 8px;
            border: 1px solid #CBD5E1;
            text-align: center;
        }
    </style>
</head>
<body>

    <!-- Header Title Section -->
    <table>
        <tr>
            <td colspan="2" style="font-size: 16pt; font-weight: bold; color: #003B65;">⚡ PLN</td>
            <td colspan="7" class="title-main">LAPORAN PESERTA MAGANG PLN</td>
            <td colspan="2" style="text-align: right; font-size: 9pt;">Dicetak oleh : Admin</td>
        </tr>
        <tr>
            <td colspan="2" style="font-size: 10pt; font-weight: bold; color: #475569;">PT PLN (Persero) UID S2JB</td>
            <td colspan="7" class="title-sub">PT PLN (Persero) UID S2JB</td>
            <td colspan="2" style="text-align: right; font-size: 9pt;">Tanggal Cetak : {{ $printedDate }} {{ $printedTime }}</td>
        </tr>
    </table>

    <br>

    <!-- Meta Information -->
    <table class="meta-table">
        <tr>
            <td style="font-weight: bold;">Total Peserta</td>
            <td>: {{ count($records) }} peserta</td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Periode</td>
            <td>: {{ $periodeText }}</td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Dicetak</td>
            <td>: {{ $printedDate }}, {{ $printedTime }} WIB</td>
        </tr>
    </table>

    <br>

    <!-- Main Data Table -->
    <table class="excel-table">
        <thead>
            <tr>
                <th style="width: 40px;">No</th>
                <th style="width: 180px;">Nama</th>
                <th style="width: 260px;">Instansi / Universitas</th>
                <th style="width: 140px;">Divisi</th>
                <th style="width: 160px;">Mentor</th>
                <th style="width: 180px;">Periode</th>
                <th style="width: 60px;">Hadir</th>
                <th style="width: 60px;">Izin</th>
                <th style="width: 60px;">Sakit</th>
                <th style="width: 60px;">Alpa</th>
                <th style="width: 90px;">Status</th>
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
                            <span class="status-finished">Selesai</span>
                        @else
                            <span class="status-active">Aktif</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="text-center" style="padding: 15px; color: #94a3b8;">
                        Tidak ada data peserta magang yang ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br>

    <!-- Ringkasan Kehadiran Table -->
    <table>
        <tr>
            <td colspan="5" style="font-size: 11pt; font-weight: bold; color: #003B65; background-color: #E2E8F0; padding: 5px;">
                RINGKASAN KEHADIRAN
            </td>
        </tr>
    </table>
    <table class="summary-table">
        <thead>
            <tr>
                <th>Total Peserta</th>
                <th>Total Hadir</th>
                <th>Total Izin</th>
                <th>Total Sakit</th>
                <th>Total Alpa</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ count($records) }}</td>
                <td>{{ $grandHadir }}</td>
                <td>{{ $grandIzin }}</td>
                <td>{{ $grandSakit }}</td>
                <td>{{ $grandAlpa }}</td>
            </tr>
        </tbody>
    </table>

</body>
</html>
