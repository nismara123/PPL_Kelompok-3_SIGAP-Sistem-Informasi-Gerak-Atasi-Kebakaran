<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekapitulasi Laporan Karhutla - SIGAP</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; color: #1f2937; margin: 28px; font-size: 12px; }
        .top { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; }
        h1 { color: #7a1b10; margin: 0 0 6px; font-size: 22px; }
        p { margin: 4px 0; color: #64748b; }
        .actions { display: flex; gap: 8px; }
        button { border: 0; border-radius: 6px; padding: 9px 13px; cursor: pointer; background: #7a1b10; color: white; }
        .summary { display: flex; gap: 12px; margin: 22px 0; }
        .card { border: 1px solid #dbe1e8; border-radius: 8px; padding: 12px 16px; min-width: 180px; }
        .card span { display: block; color: #64748b; font-size: 10px; text-transform: uppercase; font-weight: bold; }
        .card strong { display: block; font-size: 20px; margin-top: 5px; }
        h2 { font-size: 15px; margin: 24px 0 9px; color: #334155; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #cbd5e1; padding: 7px 8px; text-align: left; vertical-align: top; }
        th { background: #f1f5f9; }
        .muted { color: #64748b; }
        .footer { margin-top: 24px; font-size: 10px; color: #64748b; }
        @media print {
            body { margin: 12mm; }
            .actions { display: none; }
            thead { display: table-header-group; }
            tr { page-break-inside: avoid; }
        }
        @media (max-width: 650px) {
            body { margin: 14px; }
            .top, .summary { display: block; }
            .card { margin-top: 8px; }
            .actions { margin-top: 12px; }
            .table-wrap { overflow-x: auto; }
        }
    </style>
</head>
<body>
    <div class="top">
        <div>
            <h1>Rekapitulasi Laporan Karhutla</h1>
            <p>SIGAP — Sistem Informasi Gerak Atasi Kebakaran</p>
            <p>BPBD Kabupaten Banyumas</p>
            <p class="muted">Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }} WIB</p>
        </div>
        <div class="actions">
            <button onclick="window.print()">Cetak / Simpan PDF</button>
        </div>
    </div>

    <div class="summary">
        <div class="card">
            <span>Total Kejadian</span>
            <strong>{{ number_format($totalKejadian, 0, ',', '.') }}</strong>
        </div>
        <div class="card">
            <span>Total Luas Terdampak</span>
            <strong>{{ number_format($totalLuasTerdampak, 2, ',', '.') }} Ha</strong>
        </div>
    </div>

    <h2>Rekapitulasi per Bulan</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="width:55px">No.</th>
                    <th>Periode</th>
                    <th>Jumlah Kejadian</th>
                    <th>Total Luas Terdampak (Ha)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rekapBulanan as $index => $baris)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $baris['periode'] }}</td>
                        <td>{{ number_format($baris['jumlah'], 0, ',', '.') }}</td>
                        <td>{{ number_format($baris['luas'], 2, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" style="text-align:center">Belum ada data kejadian pada filter yang dipilih.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <h2>Detail Laporan</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Laporan</th>
                    <th>Lokasi</th>
                    <th>Kecamatan</th>
                    <th>Waktu Kejadian</th>
                    <th>Luas Terdampak</th>
                    <th>Status Verifikasi</th>
                    <th>Status Penanganan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporans as $index => $laporan)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $laporan->kode_laporan }}</td>
                        <td>{{ $laporan->lokasi }}</td>
                        <td>{{ $laporan->kecamatan ?: '-' }}</td>
                        <td>{{ $laporan->waktu_kejadian ? \Carbon\Carbon::parse($laporan->waktu_kejadian)->format('d/m/Y H:i') : '-' }}</td>
                        <td>{{ $laporan->estimasi_luas_terdampak ?: '-' }}</td>
                        <td>{{ $laporan->status ?: '-' }}</td>
                        <td>{{ $laporan->status_penanganan_terbaru ?: '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" style="text-align:center">Tidak ada laporan yang sesuai.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="footer">
        Dokumen ini dibuat secara otomatis oleh Sistem Informasi Gerak Atasi Kebakaran (SIGAP).
    </div>
</body>
</html>
