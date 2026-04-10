@extends('layouts.app')
@section('title', 'Detail Pengembalian')
@section('page-title', 'Detail Pengembalian')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.pengembalians.index') }}">Kelola Pengembalian</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection
@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header"><i class="bi bi-arrow-return-left me-2 text-primary"></i>Detail Pengembalian #{{ $pengembalian->id_pengembalian }}</div>
            <div class="card-body">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 rounded" style="background:#F9FAFB;border:1px solid var(--border);">
                            <div style="font-size:11px;color:var(--text-muted);">Peminjam</div>
                            <div style="font-weight:600;font-size:14px;">{{ $pengembalian->peminjaman->user->nama }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded" style="background:#F9FAFB;border:1px solid var(--border);">
                            <div style="font-size:11px;color:var(--text-muted);">Tanggal Kembali</div>
                            <div style="font-weight:600;font-size:14px;">{{ $pengembalian->tanggal_kembali->format('d MMMM Y') }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded" style="background:{{ $pengembalian->hari_terlambat > 0 ? '#FEF2F2' : '#F0FDF4' }};border:1px solid {{ $pengembalian->hari_terlambat > 0 ? '#FECACA' : '#BBF7D0' }};">
                            <div style="font-size:11px;color:var(--text-muted);">Keterlambatan</div>
                            <div style="font-weight:600;font-size:14px;" class="{{ $pengembalian->hari_terlambat > 0 ? 'text-danger' : 'text-success' }}">
                                {{ $pengembalian->hari_terlambat > 0 ? $pengembalian->hari_terlambat.' hari terlambat' : 'Tepat waktu' }}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded" style="background:{{ $pengembalian->denda > 0 ? '#FEF2F2' : '#F0FDF4' }};border:1px solid {{ $pengembalian->denda > 0 ? '#FECACA' : '#BBF7D0' }};">
                            <div style="font-size:11px;color:var(--text-muted);">Denda</div>
                            <div style="font-weight:700;font-size:20px;" class="{{ $pengembalian->denda > 0 ? 'text-danger' : 'text-success' }}">
                                Rp {{ number_format($pengembalian->denda,0,',','.') }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <div style="font-size:12px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:8px;">Alat Dikembalikan</div>
                    @foreach($pengembalian->peminjaman->detailPeminjamans as $d)
                    <div class="d-flex justify-content-between align-items-center p-3 mb-2 rounded" style="background:#F9FAFB;border:1px solid var(--border);">
                        <span style="font-size:13px;font-weight:500;">{{ $d->alat->nama_alat }}</span>
                        <span class="badge bg-primary">{{ $d->jumlah }} unit</span>
                    </div>
                    @endforeach
                </div>
                @if($pengembalian->catatan)
                <div class="p-3 rounded mb-3" style="background:#F9FAFB;border:1px solid var(--border);">
                    <div style="font-size:11px;color:var(--text-muted);">Catatan</div>
                    <div style="font-size:13px;">{{ $pengembalian->catatan }}</div>
                </div>
                @endif
                <a href="{{ route('admin.pengembalians.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
