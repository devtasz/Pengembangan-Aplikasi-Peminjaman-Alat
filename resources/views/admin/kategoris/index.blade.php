@extends('layouts.app')
@section('title', 'Kelola Kategori')
@section('page-title', 'Kelola Kategori')
@section('breadcrumb')
    <li class="breadcrumb-item active">Kelola Kategori</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-tag me-2 text-primary"></i>Daftar Kategori</span>
        <a href="{{ route('admin.kategoris.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah</a>
    </div>
    <div class="card-body pb-2">
        <form class="row g-2 mb-3" method="GET">
            <div class="col-md-5"><input type="text" name="search" class="form-control form-control-sm" placeholder="Cari kategori..." value="{{ request('search') }}"></div>
            <div class="col-auto"><button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button></div>
            <div class="col-auto"><a href="{{ route('admin.kategoris.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a></div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>No</th><th>Nama Kategori</th><th>Deskripsi</th><th>Jumlah Alat</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($kategoris as $i => $k)
                <tr>
                    <td style="color:var(--text-muted);">{{ $kategoris->firstItem() + $i }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:32px;height:32px;background:var(--blue-light);border-radius:8px;display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-tag" style="color:var(--blue);font-size:14px;"></i>
                            </div>
                            <span style="font-weight:600;font-size:13px;">{{ $k->nama_kategori }}</span>
                        </div>
                    </td>
                    <td style="font-size:13px;color:var(--text-muted);">{{ $k->deskripsi ?? '-' }}</td>
                    <td>
                        <span class="badge" style="background:#EEF2FF;color:var(--blue);font-size:12px;">{{ $k->alats_count }} alat</span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.kategoris.edit', $k->id_kategori) }}" class="btn btn-sm btn-outline-primary" style="font-size:11px;padding:4px 10px;"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.kategoris.destroy', $k->id_kategori) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" style="font-size:11px;padding:4px 10px;"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-5" style="color:var(--text-muted);">Tidak ada data kategori</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-body pt-3">{{ $kategoris->withQueryString()->links() }}</div>
</div>
@endsection
