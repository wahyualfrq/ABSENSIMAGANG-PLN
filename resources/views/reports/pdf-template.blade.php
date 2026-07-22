<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 10px;
            color: #1e293b;
            margin: 0;
            padding: 0;
        }
        .header-table {
            width: 100%;
            border-bottom: 2px solid #00A2E9;
            padding-bottom: 8px;
            margin-bottom: 15px;
        }
        .logo-text {
            font-size: 16px;
            font-weight: bold;
            color: #00A2E9;
        }
        .sub-logo-text {
            font-size: 10px;
            color: #64748b;
        }
        .report-title {
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            color: #0f172a;
            margin-bottom: 4px;
        }
        .period-text {
            font-size: 9px;
            color: #64748b;
            margin-bottom: 12px;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table.data-table th {
            background-color: #0f172a;
            color: #ffffff;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 8px;
            padding: 6px 8px;
            border: 1px solid #334155;
            text-align: left;
        }
        table.data-table td {
            padding: 6px 8px;
            border: 1px solid #cbd5e1;
            font-size: 9px;
        }
        table.data-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .badge-success { background-color: #dcfce7; color: #166534; }
        .badge-warning { background-color: #fef3c7; color: #92400e; }
        .badge-danger { background-color: #ffe4e6; color: #9f1239; }
        .badge-info { background-color: #e0f2fe; color: #075985; }
        .footer-table {
            width: 100%;
            margin-top: 30px;
            font-size: 9px;
        }
    </style>
</head>
<body>

    <!-- Header / Kop Surat PLN -->
    <table class="header-table">
        <tr>
            <td style="width: 70%;">
                <div class="logo-text">PT PLN (PERSERO) UID S2JB</div>
                <div class="sub-logo-text">Sistem Informasi Absensi Peserta Magang (SIMAGANG)</div>
            </td>
            <td style="width: 30%; text-align: right;" class="sub-logo-text">
                Dicetak pada: {{ $printedAt }}<br>
                Oleh: {{ $printedBy }}
            </td>
        </tr>
    </table>

    <div class="report-title">{{ $title }}</div>
    @if ($type !== 'participants')
        <div class="period-text">Periode Laporan: {{ date('d M Y', strtotime($startDate)) }} s/d {{ date('d M Y', strtotime($endDate)) }}</div>
    @endif

    <!-- Data Table -->
    <table class="data-table">
        <thead>
            @if ($type === 'participants')
                <tr>
                    <th style="width: 4%;">No</th>
                    <th style="width: 15%;">NIM / NPM</th>
                    <th style="width: 20%;">Nama Lengkap</th>
                    <th style="width: 20%;">Universitas</th>
                    <th style="width: 18%;">Divisi</th>
                    <th style="width: 13%;">Periode Magang</th>
                    <th style="width: 10%;">Status</th>
                </tr>
            @elseif ($type === 'izin_sakit')
                <tr>
                    <th style="width: 4%;">No</th>
                    <th style="width: 20%;">Nama Peserta</th>
                    <th style="width: 15%;">Jenis Pengajuan</th>
                    <th style="width: 15%;">Tanggal</th>
                    <th style="width: 30%;">Alasan Ketidakhadiran</th>
                    <th style="width: 16%;">Status Approval</th>
                </tr>
            @elseif ($type === 'wfh')
                <tr>
                    <th style="width: 4%;">No</th>
                    <th style="width: 20%;">Nama Peserta</th>
                    <th style="width: 15%;">Tanggal & Jam</th>
                    <th style="width: 45%;">Deskripsi Aktivitas Harian WFH</th>
                    <th style="width: 16%;">Status Presensi</th>
                </tr>
            @else
                <tr>
                    <th style="width: 4%;">No</th>
                    <th style="width: 22%;">Nama Peserta</th>
                    <th style="width: 18%;">Divisi</th>
                    <th style="width: 14%;">Tanggal Presensi</th>
                    <th style="width: 12%;">Jam Masuk</th>
                    <th style="width: 10%;">Tipe</th>
                    <th style="width: 20%;">Keterangan</th>
                </tr>
            @endif
        </thead>
        <tbody>
            @forelse ($records as $index => $row)
                @if ($type === 'participants')
                    <tr>
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td>{{ $row->nim }}</td>
                        <td><strong>{{ $row->name }}</strong></td>
                        <td>{{ $row->university->name ?? '-' }}</td>
                        <td>{{ $row->division->name ?? '-' }}</td>
                        <td>{{ $row->start_date?->format('d/m/y') }} - {{ $row->end_date?->format('d/m/y') }}</td>
                        <td>
                            @if($row->status === 'active') <span class="badge badge-success">AKTIF</span>
                            @elseif($row->status === 'pending') <span class="badge badge-warning">PENDING</span>
                            @else <span class="badge badge-danger">DITOLAK</span> @endif
                        </td>
                    </tr>
                @elseif ($type === 'izin_sakit')
                    <tr>
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td><strong>{{ $row->participant->name ?? '-' }}</strong></td>
                        <td><span class="badge badge-info">{{ strtoupper($row->request_type) }}</span></td>
                        <td>{{ $row->request_date?->format('d M Y') }}</td>
                        <td>{{ $row->reason }}</td>
                        <td>
                            @if($row->status === 'approved') <span class="badge badge-success">DISETUJUI</span>
                            @elseif($row->status === 'pending') <span class="badge badge-warning">PENDING</span>
                            @else <span class="badge badge-danger">DITOLAK</span> @endif
                        </td>
                    </tr>
                @elseif ($type === 'wfh')
                    <tr>
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td><strong>{{ $row->participant->name ?? '-' }}</strong></td>
                        <td>{{ $row->attendance_date?->format('d M Y') }}<br><small>{{ $row->check_in_time }} WIB</small></td>
                        <td>{{ $row->daily_activity ?? '-' }}</td>
                        <td><span class="badge badge-success">VERIFIED</span></td>
                    </tr>
                @else
                    <tr>
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td><strong>{{ $row->participant->name ?? '-' }}</strong></td>
                        <td>{{ $row->participant->division->name ?? '-' }}</td>
                        <td>{{ $row->attendance_date?->format('d M Y') }}</td>
                        <td>{{ $row->check_in_time }} WIB</td>
                        <td><span class="badge badge-info">{{ strtoupper($row->type) }}</span></td>
                        <td>
                            @if($row->is_late) <span class="badge badge-warning">TERLAMBAT</span>
                            @else <span class="badge badge-success">TEPAT WAKTU</span> @endif
                        </td>
                    </tr>
                @endif
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 20px; color: #94a3b8;">Tidak ada data ditemukan untuk kriteria laporan ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Signature Footer -->
    <table class="footer-table">
        <tr>
            <td style="width: 60%;"></td>
            <td style="width: 40%; text-align: center;">
                Palembang, {{ date('d F Y') }}<br>
                <strong>PT PLN (Persero) UID S2JB</strong><br><br><br><br>
                <u><strong>( ________________________ )</strong></u><br>
                Admin / Pembimbing Magang
            </td>
        </tr>
    </table>

</body>
</html>
