@extends('layouts.app')
@section('title', 'Kelola User')
@section('page-title', 'Kelola User')
@section('breadcrumb')
    <li class="breadcrumb-item active">Kelola User</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-people me-2 text-primary"></i>Daftar User</span>
        <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Tambah User
        </a>
    </div>
    <div class="card-body pb-2">
        <form class="row g-2 mb-3" method="GET">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama / username..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="role" class="form-select form-select-sm">
                    <option value="">Semua Role</option>
                    <option value="admin" {{ request('role')=='admin'?'selected':'' }}>Admin</option>
                    <option value="petugas" {{ request('role')=='petugas'?'selected':'' }}>Petugas</option>
                    <option value="peminjam" {{ request('role')=='peminjam'?'selected':'' }}>Peminjam</option>
                </select>
            </div>
            <div class="col-auto"><button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button></div>
            <div class="col-auto"><a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a></div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr><th>User</th><th>Username</th><th>Role</th><th>No HP</th><th>Bergabung</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($users as $i => $user)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:34px;height:34px;background:var(--blue-light);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;color:var(--blue);flex-shrink:0;">
                                {{ strtoupper(substr($user->nama,0,1)) }}
                            </div>
                            <div>
                                <div style="font-weight:600;font-size:13px;">{{ $user->nama }}</div>
                                <div style="font-size:11px;color:var(--text-muted);">{{ $user->alamat ?? 'Alamat belum diisi' }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="color:var(--text-muted);font-size:13px;">{{ $user->username }}</td>
                    <td>
                        <span class="u-role role-{{ $user->role }}" style="font-size:11px;font-weight:500;padding:3px 10px;border-radius:20px;">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td style="font-size:13px;color:var(--text-muted);">{{ $user->no_hp ?? '-' }}</td>
                    <td style="font-size:12px;color:var(--text-muted);">{{ $user->created_at->format('d/m/Y') }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.users.edit', $user->id_user) }}" class="btn btn-sm btn-outline-primary" style="font-size:11px;padding:4px 10px;">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @if($user->id_user !== auth()->id())
                            <form action="{{ route('admin.users.destroy', $user->id_user) }}" method="POST" onsubmit="return confirm('Hapus user ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" style="font-size:11px;padding:4px 10px;">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-5" style="color:var(--text-muted);">Tidak ada data user</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-body pt-3">{{ $users->withQueryString()->links() }}</div>
</div>
@endsection
