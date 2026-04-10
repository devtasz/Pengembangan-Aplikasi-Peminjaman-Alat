<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman Alat — ToolLend</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
        body { padding: 32px; color: #111827; background: white; }
        .header { display: flex; align-items: center; gap: 16px; padding-bottom: 20px; border-bottom: 2px solid #3B6FE8; margin-bottom: 24px; }
        .logo { width: 52px; height: 52px; background: #3B6FE8; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 26px; flex-shrink: 0; }
        .header-text h1 { font-size: 22px; font-weight: 800; color: #111827; }
        .header-text p { font-size: 13px; color: #6B7280; margin-top: 2px; }
        .meta { display: flex; gap: 16px; margin-bottom: 20px; }
        .meta-box { background: #F9FAFB; border: 1px solid #E5E7EB; border-radius: 10px; padding: 10px 16px; font-size: 13px; }
        .meta-box .label { color: #6B7280; font-size: 11px; }
        .meta-box .value { font-weight: 700; font-size: 18px; color: #111827; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        thead th { background: #3B6FE8; color: white; padding: 10px 12px; text-align: left; font-weight: 600; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; }
        tbody td { padding: 9px 12px; border-bottom: 1px solid #F3F4F6; }
        tbody tr:nth-child(even) { background: #F9FAFB; }
        .total-row { background: #EFF6FF !important; font-weight: 700; }
        .footer { margin-top: 40px; display: flex; justify-content: space-between; }
        .sign-box { text-align: center; }
        .sign-line { border-top: 1px solid #374151; width: 160px; margin: 48px auto 6px; }
        .sign-name { font-size: 13px; font-weight: 600; }
        .sign-role { font-size: 11px; color: #6B7280; }
        .total-denda { background: #FEF2F2; border: 2px solid #FECACA; border-radius: 10px; padding: 14px 20px; margin-top: 16px; text-align: right; }
        .total-denda .label { font-size: 12px; color: #6B7280; }
        .total-denda .value { font-size: 22px; font-weight: 800; color: #DC2626; }
        @media print {
            .no-print { display: none !important; }
            body { padding: 16px; }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">🔧</div>
        <div class="header-text">
            <h1>ToolLend — Laporan Peminjaman Alat</h1>
            <p>SMK Rekayasa Perangkat Lunak · Dicetak: {{ now()->isoFormat('dddd, D MMMM Y, HH:mm') }}</p>
        </div>
    </div>

    <div class="meta">
        <div class="meta-box">
            <div class="label">Total Peminjaman</div>
            <div class="value">{{ $peminjamans->count() }}</div>
        </div>
        <div class="meta-box">
            <div class="label">Dikembalikan</div>
            <div class="value">{{ $peminjamans->where('status','dikembalikan')->count() }}</div>
        </div>
        <div class="meta-box">
            <div class="label">Sedang Dipinjam</div>
            <div class="value">{{ $peminjamans->where('status','dipinjam')->count() }}</div>
        </div>
        <div class="meta-box">
            <div class="label">Menunggu</div>
            <div class="value">{{ $peminjamans->where('status','menunggu')->count() }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th><th>Peminjam</th><th>Alat</th><th>Tgl Pinjam</th>
                <th>Jatuh Tempo</th><th>Tgl Kembali</th><th>Terlambat</th><th>Denda</th><th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($peminjamans as $i => $p)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $p->user->nama }}</td>
                <td>@foreach($p->detailPeminjamans as $d){{ $d->alat->nama_alat }} ({{ $d->jumlah }}){{ !$loop->last ? ', ' : '' }}@endforeach</td>
                <td>{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                <td>{{ $p->tanggal_jatuh_tempo->format('d/m/Y') }}</td>
                <td>{{ $p->pengembalian?->tanggal_kembali?->format('d/m/Y') ?? '-' }}</td>
                <td>{{ $p->pengembalian?->hari_terlambat ?? 0 }} hari</td>
                <td>Rp {{ number_format($p->pengembalian?->denda ?? 0, 0, ',', '.') }}</td>
                <td>{{ ucfirst($p->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total-denda">
        <div class="label">Total Denda Terkumpul</div>
        <div class="value">Rp {{ number_format($totalDenda, 0, ',', '.') }}</div>
    </div>

    <div class="footer">
        <div class="sign-box">
            <div style="font-size:12px;color:#6B7280;">Mengetahui,</div>
            <div style="font-size:12px;color:#6B7280;">Kepala Sekolah</div>
            <div class="sign-line"></div>
            <div class="sign-name">( ........................... )</div>
        </div>
        <div class="sign-box">
            <div style="font-size:12px;color:#6B7280;">{{ now()->isoFormat('D MMMM Y') }}</div>
            <div style="font-size:12px;color:#6B7280;">Petugas</div>
            <div class="sign-line"></div>
            <div class="sign-name">( {{ auth()->user()->nama }} )</div>
        </div>
    </div>

    <div class="no-print" style="text-align:center;margin-top:28px;display:flex;gap:10px;justify-content:center;">
        <button onclick="window.print()" style="background:#3B6FE8;color:white;border:none;padding:11px 24px;border-radius:10px;font-weight:600;cursor:pointer;font-size:14px;">
            🖨️ Cetak / Simpan PDF
        </button>
        <button onclick="window.close()" style="background:#F3F4F6;color:#374151;border:none;padding:11px 24px;border-radius:10px;font-weight:600;cursor:pointer;font-size:14px;">
            ✕ Tutup
        </button>
    </div>
</body>
</html>
