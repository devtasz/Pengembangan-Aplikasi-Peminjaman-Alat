@extends('layouts.app')
@section('title', 'Kelola Pengembalian')
@section('page-title', 'Kelola Pengembalian')
@section('breadcrumb')
    <li class="breadcrumb-item active">Kelola Pengembalian</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header"><i class="bi bi-arrow-return-left me-2 text-primary"></i>Daftar Pengembalian</div>
    <div class="card-body pb-2">
        <form class="row g-2 mb-3" method="GET">
            <div class="col-md-5"><input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama peminjam..." value="{{ request('search') }}"></div>
            <div class="col-auto"><button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button></div>
            <div class="col-auto"><a href="{{ route('admin.pengembalians.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a></div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>#</th><th>Peminjam</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Terlambat</th><th>Denda</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($pengembalians as $pg)
                <tr>
                    <td style="color:var(--text-muted);font-size:12px;">#{{ $pg->id_pengembalian }}</td>
                    <td>
                        <div style="font-weight:600;font-size:13px;">{{ $pg->peminjaman->user->nama }}</div>
                        <div style="font-size:11px;color:var(--text-muted);">Peminjaman #{{ $pg->id_peminjaman }}</div>
                    </td>
                    <td style="font-size:13px;color:var(--text-muted);">{{ $pg->peminjaman->tanggal_pinjam->format('d/m/Y') }}</td>
                    <td style="font-size:13px;">{{ $pg->tanggal_kembali->format('d/m/Y') }}</td>
                    <td>
                        @if($pg->hari_terlambat > 0)
                            <span class="badge bg-danger">{{ $pg->hari_terlambat }} hari</span>
                        @else
                            <span class="badge bg-success">Tepat waktu</span>
                        @endif
                    </td>
                    <td style="font-weight:600;font-size:13px;" class="{{ $pg->denda > 0 ? 'text-danger' : 'text-success' }}">
                        Rp {{ number_format($pg->denda,0,',','.') }}
                    </td>
                    <td>
                        <a href="{{ route('admin.pengembalians.show', $pg->id_pengembalian) }}" class="btn btn-sm btn-outline-primary" style="font-size:11px;padding:4px 10px;"><i class="bi bi-eye"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-5" style="color:var(--text-muted);">Belum ada data pengembalian</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-body pt-3">{{ $pengembalians->withQueryString()->links() }}</div>
</div>
@endsection
