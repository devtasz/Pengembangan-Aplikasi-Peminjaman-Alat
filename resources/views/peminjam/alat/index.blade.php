@extends('layouts.app')
@section('title', 'Daftar Alat')
@section('page-title', 'Daftar Alat Tersedia')
@section('breadcrumb')
    <li class="breadcrumb-item active">Daftar Alat</li>
@endsection
@section('content')
<div class="card mb-3">
    <div class="card-body py-2">
        <form class="row g-2" method="GET">
            <div class="col-md-5"><input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama alat..." value="{{ request('search') }}"></div>
            <div class="col-md-3">
                <select name="kategori" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $k)
                    <option value="{{ $k->id_kategori }}" {{ request('kategori')==$k->id_kategori?'selected':'' }}>{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto"><button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button></div>
            <div class="col-auto"><a href="{{ route('peminjam.alat.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a></div>
        </form>
    </div>
</div>

<div class="row g-3">
    @forelse($alats as $alat)
    <div class="col-md-4 col-sm-6">
        <div class="card h-100" style="transition:all 0.2s;cursor:default;" onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateY(0)';this.style.boxShadow=''">
            <div class="card-body">
                <div class="d-flex align-items-start gap-3">
                    <div style="width:48px;height:48px;background:var(--blue-light);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0;">
                        🔧
                    </div>
                    <div class="flex-grow-1">
                        <div style="font-weight:700;font-size:14px;margin-bottom:4px;">{{ $alat->nama_alat }}</div>
                        <span class="badge" style="background:#EEF2FF;color:var(--blue);font-size:11px;">{{ $alat->kategori->nama_kategori }}</span>
                        <div class="mt-2" style="font-size:12px;color:var(--text-muted);">{{ Str::limit($alat->deskripsi, 60) ?? 'Tidak ada deskripsi' }}</div>
                        <div class="mt-2 d-flex align-items-center justify-content-between">
                            <span class="badge bg-success">Stok: {{ $alat->stok }}</span>
                            @if($alat->lokasi)
                            <span style="font-size:11px;color:var(--text-muted);"><i class="bi bi-geo-alt me-1"></i>{{ $alat->lokasi }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer" style="background:#F9FAFB;border-top:1px solid var(--border);padding:12px 16px;">
                <a href="{{ route('peminjam.peminjaman.create') }}" class="btn btn-primary btn-sm w-100">
                    <i class="bi bi-plus-circle me-1"></i>Pinjam Alat Ini
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center py-5">
                <div style="font-size:48px;margin-bottom:12px;">🔍</div>
                <h5 style="color:var(--text-muted);">Tidak ada alat tersedia</h5>
                <p style="color:var(--text-muted);font-size:13px;">Coba ubah filter pencarian</p>
            </div>
        </div>
    </div>
    @endforelse
</div>
<div class="mt-3">{{ $alats->withQueryString()->links() }}</div>
@endsection
