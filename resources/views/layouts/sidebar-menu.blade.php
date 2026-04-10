@php $role = auth()->user()->role; $route = request()->route()->getName(); @endphp

@if($role === 'admin')
    <div class="nav-section-label">Utama</div>
    <a href="{{ route('dashboard') }}" class="nav-item {{ str_starts_with($route,'dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid-1x2"></i> Dashboard
    </a>

    <div class="nav-section-label">Manajemen</div>
    <a href="{{ route('admin.users.index') }}" class="nav-item {{ str_starts_with($route,'admin.users') ? 'active' : '' }}">
        <i class="bi bi-people"></i> Kelola User
    </a>
    <a href="{{ route('admin.kategoris.index') }}" class="nav-item {{ str_starts_with($route,'admin.kategoris') ? 'active' : '' }}">
        <i class="bi bi-tag"></i> Kelola Kategori
    </a>
    <a href="{{ route('admin.alats.index') }}" class="nav-item {{ str_starts_with($route,'admin.alats') ? 'active' : '' }}">
        <i class="bi bi-tools"></i> Kelola Alat
    </a>

    <div class="nav-section-label">Transaksi</div>
    <a href="{{ route('admin.peminjamans.index') }}" class="nav-item {{ str_starts_with($route,'admin.peminjamans') ? 'active' : '' }}">
        <i class="bi bi-clipboard-check"></i> Peminjaman
    </a>
    <a href="{{ route('admin.pengembalians.index') }}" class="nav-item {{ str_starts_with($route,'admin.pengembalians') ? 'active' : '' }}">
        <i class="bi bi-arrow-return-left"></i> Pengembalian
    </a>

    <div class="nav-section-label">Sistem</div>
    <a href="{{ route('admin.logs.index') }}" class="nav-item {{ str_starts_with($route,'admin.logs') ? 'active' : '' }}">
        <i class="bi bi-journal-text"></i> Log Aktivitas
    </a>

@elseif($role === 'petugas')
    <div class="nav-section-label">Utama</div>
    <a href="{{ route('dashboard') }}" class="nav-item {{ str_starts_with($route,'dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid-1x2"></i> Dashboard
    </a>

    <div class="nav-section-label">Transaksi</div>
    <a href="{{ route('petugas.peminjamans.index') }}" class="nav-item {{ str_starts_with($route,'petugas.peminjamans') ? 'active' : '' }}">
        <i class="bi bi-clipboard-check"></i> Peminjaman
    </a>
    <a href="{{ route('petugas.pengembalians.index') }}" class="nav-item {{ str_starts_with($route,'petugas.pengembalians') ? 'active' : '' }}">
        <i class="bi bi-arrow-return-left"></i> Pengembalian
    </a>

    <div class="nav-section-label">Laporan</div>
    <a href="{{ route('petugas.laporan.index') }}" class="nav-item {{ str_starts_with($route,'petugas.laporan') ? 'active' : '' }}">
        <i class="bi bi-bar-chart-line"></i> Laporan
    </a>

@elseif($role === 'peminjam')
    <div class="nav-section-label">Utama</div>
    <a href="{{ route('dashboard') }}" class="nav-item {{ str_starts_with($route,'dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid-1x2"></i> Dashboard
    </a>

    <div class="nav-section-label">Peminjaman</div>
    <a href="{{ route('peminjam.alat.index') }}" class="nav-item {{ str_starts_with($route,'peminjam.alat') ? 'active' : '' }}">
        <i class="bi bi-tools"></i> Daftar Alat
    </a>
    <a href="{{ route('peminjam.peminjaman.create') }}" class="nav-item {{ $route === 'peminjam.peminjaman.create' ? 'active' : '' }}">
        <i class="bi bi-plus-circle"></i> Ajukan Peminjaman
    </a>
    <a href="{{ route('peminjam.peminjaman.index') }}" class="nav-item {{ str_starts_with($route,'peminjam.peminjaman') && $route !== 'peminjam.peminjaman.create' ? 'active' : '' }}">
        <i class="bi bi-clock-history"></i> Riwayat
    </a>
@endif
