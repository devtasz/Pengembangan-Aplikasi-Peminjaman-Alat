@extends('layouts.app')
@section('title', 'Detail Peminjaman')
@section('page-title', 'Detail Peminjaman')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('petugas.peminjamans.index') }}">Peminjaman</a></li>
    <li class="breadcrumb-item active">#{{ $peminjaman->id_peminjaman }}</li>
@endsection
@section('content')
<div class="row g-3">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center py-4">
                <div style="width:56px;height:56px;background:var(--blue-light);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:22px;font-weight:700;color:var(--blue);margin:0 auto 12px;">
                    {{ strtoupper(substr($peminjaman->user->nama,0,1)) }}
                </div>
                <div style="font-weight:700;font-size:15px;">{{ $peminjaman->user->nama }}</div>
                <div style="font-size:12px;color:var(--text-muted);">{{ $peminjaman->user->username }}</div>
                <div style="font-size:12px;color:var(--text-muted);margin-top:4px;">{{ $peminjaman->user->no_hp ?? 'No HP tidak ada' }}</div>
            </div>
        </div>
        <div class="card mt-3">
            <div class="card-header"><i class="bi bi-info-circle me-2"></i>Info Peminjaman</div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-6">
                        <div style="font-size:11px;color:var(--text-muted);">Tgl Pinjam</div>
                        <div style="font-size:13px;font-weight:500;">{{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}</div>
                    </div>
                    <div class="col-6">
                        <div style="font-size:11px;color:var(--text-muted);">Jatuh Tempo</div>
                        <div style="font-size:13px;font-weight:500;" class="{{ $peminjaman->status === 'dipinjam' && $peminjaman->tanggal_jatuh_tempo->isPast() ? 'text-danger' : '' }}">
                            {{ $peminjaman->tanggal_jatuh_tempo->format('d/m/Y') }}
                        </div>
                    </div>
                    <div class="col-12 mt-2">
                        <div style="font-size:11px;color:var(--text-muted);">Status</div>
                        <div class="mt-1">{!! $peminjaman->status_badge !!}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><i class="bi bi-list-ul me-2 text-primary"></i>Alat yang Dipinjam</div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Nama Alat</th><th>Kategori</th><th>Jumlah</th><th>Stok Saat Ini</th></tr></thead>
                    <tbody>
                        @foreach($peminjaman->detailPeminjamans as $d)
                        <tr>
                            <td style="font-weight:600;font-size:13px;">{{ $d->alat->nama_alat }}</td>
                            <td><span class="badge" style="background:#EEF2FF;color:var(--blue);">{{ $d->alat->kategori->nama_kategori }}</span></td>
                            <td><span class="badge bg-primary">{{ $d->jumlah }}</span></td>
                            <td>
                                @if($d->alat->stok == 0)
                                    <span class="badge bg-danger">Habis</span>
                                @else
                                    <span class="badge bg-success">{{ $d->alat->stok }}</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if($peminjaman->status === 'menunggu')
        <div class="card mt-3">
            <div class="card-header"><i class="bi bi-check2-circle me-2 text-success"></i>Tindakan</div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-md-6">
                        <form action="{{ route('petugas.peminjamans.setujui', $peminjaman->id_peminjaman) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success w-100" onclick="return confirm('Setujui peminjaman ini? Stok alat akan dikurangi.')">
                                <i class="bi bi-check-circle me-1"></i>Setujui Peminjaman
                            </button>
                        </form>
                    </div>
                    <div class="col-md-6">
                        <button type="button" class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#tolakModal">
                            <i class="bi bi-x-circle me-1"></i>Tolak Peminjaman
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @if($peminjaman->status === 'dipinjam' && !$peminjaman->pengembalian)
        <div class="mt-3">
            <a href="{{ route('petugas.pengembalians.create', $peminjaman->id_peminjaman) }}" class="btn btn-primary">
                <i class="bi bi-arrow-return-left me-1"></i>Proses Pengembalian
            </a>
        </div>
        @endif

        <div class="mt-3">
            <a href="{{ route('petugas.peminjamans.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
        </div>
    </div>
</div>

<!-- Modal Tolak -->
<div class="modal fade" id="tolakModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:16px;border:none;">
            <div class="modal-header" style="border-bottom:1px solid var(--border);">
                <h5 class="modal-title" style="font-size:15px;font-weight:700;">Tolak Peminjaman</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('petugas.peminjamans.tolak', $peminjaman->id_peminjaman) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                    <textarea name="keterangan" class="form-control" rows="3" placeholder="Tuliskan alasan penolakan..." required></textarea>
                </div>
                <div class="modal-footer" style="border-top:1px solid var(--border);">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger btn-sm">Tolak Peminjaman</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
