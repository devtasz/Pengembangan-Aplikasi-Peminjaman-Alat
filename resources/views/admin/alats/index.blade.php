@extends('layouts.app')
@section('title', 'Kelola Alat')
@section('page-title', 'Kelola Alat')
@section('breadcrumb')
    <li class="breadcrumb-item active">Kelola Alat</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-tools me-2 text-primary"></i>Daftar Alat</span>
        <a href="{{ route('admin.alats.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Alat</a>
    </div>
    <div class="card-body pb-2">
        <form class="row g-2 mb-3" method="GET">
            <div class="col-md-4"><input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama alat..." value="{{ request('search') }}"></div>
            <div class="col-md-3">
                <select name="kategori" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $k)
                    <option value="{{ $k->id_kategori }}" {{ request('kategori')==$k->id_kategori?'selected':'' }}>{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto"><button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button></div>
            <div class="col-auto"><a href="{{ route('admin.alats.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a></div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Nama Alat</th><th>Kategori</th><th>Stok</th><th>Lokasi</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($alats as $alat)
                <tr>
                    <td>
                        <div style="font-weight:600;font-size:13px;">{{ $alat->nama_alat }}</div>
                        <div style="font-size:11px;color:var(--text-muted);">{{ Str::limit($alat->deskripsi, 50) ?? '-' }}</div>
                    </td>
                    <td>
                        <span class="badge" style="background:#EEF2FF;color:var(--blue);">{{ $alat->kategori->nama_kategori }}</span>
                    </td>
                    <td>
                        @if($alat->stok == 0)
                            <span class="badge bg-danger">Habis</span>
                        @elseif($alat->stok <= 2)
                            <span class="badge bg-warning text-dark">{{ $alat->stok }} (Sedikit)</span>
                        @else
                            <span class="badge bg-success">{{ $alat->stok }}</span>
                        @endif
                    </td>
                    <td style="font-size:13px;color:var(--text-muted);">{{ $alat->lokasi ?? '-' }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.alats.show', $alat->id_alat) }}" class="btn btn-sm btn-outline-secondary" style="font-size:11px;padding:4px 10px;"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('admin.alats.edit', $alat->id_alat) }}" class="btn btn-sm btn-outline-primary" style="font-size:11px;padding:4px 10px;"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.alats.destroy', $alat->id_alat) }}" method="POST" onsubmit="return confirm('Hapus alat ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" style="font-size:11px;padding:4px 10px;"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-5" style="color:var(--text-muted);">Tidak ada data alat</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-body pt-3">{{ $alats->withQueryString()->links() }}</div>
</div>
@endsection
