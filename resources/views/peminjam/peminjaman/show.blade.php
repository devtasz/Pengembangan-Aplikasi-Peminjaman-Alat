@extends('layouts.app')
@section('title', 'Detail Peminjaman')
@section('page-title', 'Detail Peminjaman')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('peminjam.peminjaman.index') }}">Riwayat</a></li>
    <li class="breadcrumb-item active">#{{ $peminjaman->id_peminjaman }}</li>
@endsection
@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clipboard me-2 text-primary"></i>Detail Peminjaman #{{ $peminjaman->id_peminjaman }}</span>
                {!! $peminjaman->status_badge !!}
            </div>
            <div class="card-body">
                <div class="row g-3 mb-4">
                    <div class="col-4">
                        <div class="p-3 rounded text-center" style="background:#F9FAFB;border:1px solid var(--border);">
                            <div style="font-size:11px;color:var(--text-muted);">Tgl Pinjam</div>
                            <div style="font-weight:600;font-size:13px;">{{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 rounded text-center" style="background:{{ $peminjaman->status === 'dipinjam' && $peminjaman->tanggal_jatuh_tempo->isPast() ? '#FEF2F2' : '#F9FAFB' }};border:1px solid {{ $peminjaman->status === 'dipinjam' && $peminjaman->tanggal_jatuh_tempo->isPast() ? '#FECACA' : 'var(--border)' }};">
                            <div style="font-size:11px;color:var(--text-muted);">Jatuh Tempo</div>
                            <div style="font-weight:600;font-size:13px;" class="{{ $peminjaman->status === 'dipinjam' && $peminjaman->tanggal_jatuh_tempo->isPast() ? 'text-danger' : '' }}">
                                {{ $peminjaman->tanggal_jatuh_tempo->format('d/m/Y') }}
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 rounded text-center" style="background:{{ ($peminjaman->pengembalian?->denda ?? 0) > 0 ? '#FEF2F2' : '#F0FDF4' }};border:1px solid {{ ($peminjaman->pengembalian?->denda ?? 0) > 0 ? '#FECACA' : '#BBF7D0' }};">
                            <div style="font-size:11px;color:var(--text-muted);">Denda</div>
                            <div style="font-weight:700;font-size:14px;" class="{{ ($peminjaman->pengembalian?->denda ?? 0) > 0 ? 'text-danger' : 'text-success' }}">
                                Rp {{ number_format($peminjaman->pengembalian?->denda ?? 0, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </div>

                <div style="font-size:12px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:10px;">Alat yang Dipinjam</div>
                @foreach($peminjaman->detailPeminjamans as $d)
                <div class="d-flex justify-content-between align-items-center p-3 mb-2 rounded" style="background:#F9FAFB;border:1px solid var(--border);">
                    <div>
                        <div style="font-weight:600;font-size:13px;">{{ $d->alat->nama_alat }}</div>
                        <div style="font-size:11px;color:var(--text-muted);">{{ $d->alat->kategori->nama_kategori }}@if($d->alat->lokasi) · {{ $d->alat->lokasi }}@endif</div>
                    </div>
                    <span class="badge bg-primary">{{ $d->jumlah }} unit</span>
                </div>
                @endforeach

                @if($peminjaman->keterangan)
                <div class="p-3 rounded mt-3" style="background:#FEF2F2;border:1px solid #FECACA;">
                    <div style="font-size:11px;color:#DC2626;font-weight:600;">Alasan Penolakan</div>
                    <div style="font-size:13px;color:#991B1B;">{{ $peminjaman->keterangan }}</div>
                </div>
                @endif

                @if($peminjaman->pengembalian)
                <div class="p-3 rounded mt-3" style="background:#F0FDF4;border:1px solid #BBF7D0;">
                    <div style="font-size:11px;color:#16A34A;font-weight:600;margin-bottom:4px;"><i class="bi bi-check-circle-fill me-1"></i>Sudah Dikembalikan</div>
                    <div style="font-size:13px;">Tanggal: <strong>{{ $peminjaman->pengembalian->tanggal_kembali->format('d MMMM Y') }}</strong></div>
                    @if($peminjaman->pengembalian->catatan)
                    <div style="font-size:13px;">Catatan: {{ $peminjaman->pengembalian->catatan }}</div>
                    @endif
                </div>
                @endif

                @if($peminjaman->status === 'dipinjam')
                <div class="p-3 rounded mt-3" style="background:#EFF6FF;border:1px solid #BFDBFE;">
                    <div style="font-size:13px;color:#1E40AF;"><i class="bi bi-info-circle me-1"></i>Untuk mengembalikan alat, silakan hubungi petugas secara langsung.</div>
                </div>
                @endif

                <div class="mt-4">
                    <a href="{{ route('peminjam.peminjaman.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
