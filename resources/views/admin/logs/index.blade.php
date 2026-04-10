@extends('layouts.app')
@section('title', 'Log Aktivitas')
@section('page-title', 'Log Aktivitas')
@section('breadcrumb')
    <li class="breadcrumb-item active">Log Aktivitas</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header"><i class="bi bi-journal-text me-2 text-primary"></i>Log Aktivitas Sistem</div>
    <div class="card-body pb-2">
        <form class="row g-2 mb-3" method="GET">
            <div class="col-md-4"><input type="text" name="search" class="form-control form-control-sm" placeholder="Cari aktivitas / user..." value="{{ request('search') }}"></div>
            <div class="col-md-3">
                <select name="modul" class="form-select form-select-sm">
                    <option value="">Semua Modul</option>
                    @foreach($moduls as $m)
                    <option value="{{ $m }}" {{ request('modul')==$m?'selected':'' }}>{{ $m }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto"><button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button></div>
            <div class="col-auto"><a href="{{ route('admin.logs.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a></div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Waktu</th><th>User</th><th>Aktivitas</th><th>Modul</th><th>Detail</th><th>IP</th></tr></thead>
            <tbody>
                @forelse($logs as $log)
                <tr>
                    <td style="font-size:12px;color:var(--text-muted);white-space:nowrap;">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <div style="font-size:13px;font-weight:500;">{{ $log->user?->nama ?? 'System' }}</div>
                        <div style="font-size:11px;color:var(--text-muted);">{{ $log->user?->role ?? '' }}</div>
                    </td>
                    <td style="font-size:13px;font-weight:500;">{{ $log->aktivitas }}</td>
                    <td>
                        @if($log->modul)
                        <span class="badge" style="background:#EEF2FF;color:var(--blue);font-size:11px;">{{ $log->modul }}</span>
                        @endif
                    </td>
                    <td style="font-size:12px;color:var(--text-muted);">{{ $log->detail ?? '-' }}</td>
                    <td style="font-size:12px;color:var(--text-muted);">{{ $log->ip_address ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-5" style="color:var(--text-muted);">Belum ada log aktivitas</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-body pt-3">{{ $logs->withQueryString()->links() }}</div>
</div>
@endsection
