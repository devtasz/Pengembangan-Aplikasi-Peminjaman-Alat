@extends('layouts.app')
@section('title', 'Proses Pengembalian')
@section('page-title', 'Proses Pengembalian')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('petugas.pengembalians.index') }}">Pengembalian</a></li>
    <li class="breadcrumb-item active">Proses</li>
@endsection
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <!-- Info Peminjaman -->
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div style="width:44px;height:44px;background:var(--blue-light);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:700;color:var(--blue);">
                        {{ strtoupper(substr($peminjaman->user->nama,0,1)) }}
                    </div>
                    <div>
                        <div style="font-weight:700;font-size:15px;">{{ $peminjaman->user->nama }}</div>
                        <div style="font-size:12px;color:var(--text-muted);">Peminjaman #{{ $peminjaman->id_peminjaman }}</div>
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-4">
                        <div style="font-size:11px;color:var(--text-muted);">Tgl Pinjam</div>
                        <div style="font-size:13px;font-weight:500;">{{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}</div>
                    </div>
                    <div class="col-4">
                        <div style="font-size:11px;color:var(--text-muted);">Jatuh Tempo</div>
                        <div style="font-size:13px;font-weight:500;" class="{{ now()->gt($peminjaman->tanggal_jatuh_tempo) ? 'text-danger' : '' }}">
                            {{ $peminjaman->tanggal_jatuh_tempo->format('d/m/Y') }}
                        </div>
                    </div>
                    <div class="col-4">
                        <div style="font-size:11px;color:var(--text-muted);">Alat</div>
                        <div style="font-size:13px;font-weight:500;">{{ $peminjaman->detailPeminjamans->count() }} item</div>
                    </div>
                </div>
                <div class="mt-2">
                    @foreach($peminjaman->detailPeminjamans as $d)
                        <span class="badge" style="background:#F3F4F6;color:#374151;margin-right:4px;">{{ $d->alat->nama_alat }} ({{ $d->jumlah }})</span>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Form -->
        <div class="card">
            <div class="card-header"><i class="bi bi-arrow-return-left me-2 text-primary"></i>Form Pengembalian</div>
            <div class="card-body">
                <form action="{{ route('petugas.pengembalians.store', $peminjaman->id_peminjaman) }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Pengembalian <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_kembali" id="tanggal_kembali" class="form-control @error('tanggal_kembali') is-invalid @enderror"
                                   value="{{ $today }}" min="{{ $peminjaman->tanggal_pinjam->format('Y-m-d') }}"
                                   onchange="hitungDenda(this.value)">
                            @error('tanggal_kembali')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Catatan</label>
                            <input type="text" name="catatan" class="form-control" placeholder="Kondisi alat saat dikembalikan...">
                        </div>
                    </div>

                    <!-- Kalkulasi Denda -->
                    <div class="mt-4 p-4 rounded" id="dendaBox" style="background:#F9FAFB;border:1px solid var(--border);">
                        <div style="font-size:12px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:12px;">Kalkulasi Denda</div>
                        <div class="row g-3 text-center">
                            <div class="col-4">
                                <div style="font-size:11px;color:var(--text-muted);">Jatuh Tempo</div>
                                <div style="font-weight:600;font-size:14px;">{{ $peminjaman->tanggal_jatuh_tempo->format('d/m/Y') }}</div>
                            </div>
                            <div class="col-4">
                                <div style="font-size:11px;color:var(--text-muted);">Hari Terlambat</div>
                                <div style="font-weight:700;font-size:20px;" id="hariTerlambat" class="{{ $hitungDenda['hari_terlambat'] > 0 ? 'text-danger' : 'text-success' }}">
                                    {{ $hitungDenda['hari_terlambat'] }}
                                </div>
                            </div>
                            <div class="col-4">
                                <div style="font-size:11px;color:var(--text-muted);">Total Denda</div>
                                <div style="font-weight:700;font-size:18px;" id="totalDenda" class="{{ $hitungDenda['denda'] > 0 ? 'text-danger' : 'text-success' }}">
                                    Rp {{ number_format($hitungDenda['denda'],0,',','.') }}
                                </div>
                            </div>
                        </div>
                        <div class="text-center mt-2" style="font-size:11px;color:var(--text-muted);">
                            <i class="bi bi-info-circle me-1"></i>Denda: Rp 5.000 per hari keterlambatan
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary" onclick="return confirm('Proses pengembalian ini?')">
                            <i class="bi bi-check-circle me-1"></i>Proses Pengembalian
                        </button>
                        <a href="{{ route('petugas.pengembalians.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const idPeminjaman = {{ $peminjaman->id_peminjaman }};
function hitungDenda(tanggalKembali) {
    fetch('{{ route("hitung.denda") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body: JSON.stringify({ id_peminjaman: idPeminjaman, tanggal_kembali: tanggalKembali })
    })
    .then(r => r.json())
    .then(data => {
        const hari = document.getElementById('hariTerlambat');
        const denda = document.getElementById('totalDenda');
        hari.textContent = data.hari_terlambat;
        hari.className = data.hari_terlambat > 0 ? 'text-danger' : 'text-success';
        hari.style.fontWeight = '700'; hari.style.fontSize = '20px';
        denda.textContent = 'Rp ' + data.denda.toLocaleString('id-ID');
        denda.className = data.denda > 0 ? 'text-danger' : 'text-success';
        denda.style.fontWeight = '700'; denda.style.fontSize = '18px';
    });
}
</script>
@endpush
