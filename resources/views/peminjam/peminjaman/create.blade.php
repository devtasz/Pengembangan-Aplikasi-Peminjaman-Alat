@extends('layouts.app')
@section('title', 'Ajukan Peminjaman')
@section('page-title', 'Ajukan Peminjaman')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('peminjam.peminjaman.index') }}">Riwayat</a></li>
    <li class="breadcrumb-item active">Ajukan Peminjaman</li>
@endsection
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><i class="bi bi-plus-circle me-2 text-primary"></i>Form Pengajuan Peminjaman</div>
            <div class="card-body">
                <form action="{{ route('peminjam.peminjaman.store') }}" method="POST" id="formPeminjaman">
                    @csrf
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Pinjam <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_pinjam" class="form-control @error('tanggal_pinjam') is-invalid @enderror"
                                   value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}">
                            @error('tanggal_pinjam')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Jatuh Tempo <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_jatuh_tempo" class="form-control @error('tanggal_jatuh_tempo') is-invalid @enderror"
                                   value="{{ old('tanggal_jatuh_tempo') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                            @error('tanggal_jatuh_tempo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div style="font-size:13px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;">
                            <i class="bi bi-tools me-1"></i>Pilih Alat
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="tambahBaris()">
                            <i class="bi bi-plus-lg me-1"></i>Tambah Alat
                        </button>
                    </div>

                    @error('alat')
                    <div class="alert alert-danger">{{ $message }}</div>
                    @enderror

                    <div id="alatContainer">
                        <div class="alat-baris row g-2 mb-2 align-items-end" data-index="0">
                            <div class="col-md-7">
                                <label class="form-label" style="font-size:12px;">Nama Alat <span class="text-danger">*</span></label>
                                <select name="alat[0][id_alat]" class="form-select" required>
                                    <option value="">-- Pilih Alat --</option>
                                    @foreach($alats as $a)
                                    <option value="{{ $a->id_alat }}" data-stok="{{ $a->stok }}">
                                        {{ $a->nama_alat }} (Stok: {{ $a->stok }}) — {{ $a->kategori->nama_kategori }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" style="font-size:12px;">Jumlah <span class="text-danger">*</span></label>
                                <input type="number" name="alat[0][jumlah]" class="form-control" min="1" value="1" required>
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-outline-danger w-100" onclick="hapusBaris(this)" disabled>
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send me-1"></i>Ajukan Peminjaman
                        </button>
                        <a href="{{ route('peminjam.peminjaman.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card mt-3" style="background:#EFF6FF;border-color:#BFDBFE;">
            <div class="card-body py-3">
                <div style="font-size:13px;font-weight:600;color:var(--blue);margin-bottom:8px;"><i class="bi bi-info-circle me-1"></i>Informasi</div>
                <ul class="mb-0" style="font-size:13px;color:#1E40AF;padding-left:16px;">
                    <li>Peminjaman diproses setelah disetujui petugas</li>
                    <li>Denda keterlambatan: <strong>Rp 5.000 per hari</strong></li>
                    <li>Pastikan jumlah tidak melebihi stok tersedia</li>
                    <li>Hubungi petugas untuk proses pengembalian</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let index = 1;
const alatsData = @json($alats);

function tambahBaris() {
    const container = document.getElementById('alatContainer');
    const div = document.createElement('div');
    div.className = 'alat-baris row g-2 mb-2 align-items-end';
    div.dataset.index = index;
    div.innerHTML = `
        <div class="col-md-7">
            <label class="form-label" style="font-size:12px;">Nama Alat <span class="text-danger">*</span></label>
            <select name="alat[${index}][id_alat]" class="form-select" required>
                <option value="">-- Pilih Alat --</option>
                ${alatsData.map(a => `<option value="${a.id_alat}">${a.nama_alat} (Stok: ${a.stok}) — ${a.kategori.nama_kategori}</option>`).join('')}
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label" style="font-size:12px;">Jumlah <span class="text-danger">*</span></label>
            <input type="number" name="alat[${index}][jumlah]" class="form-control" min="1" value="1" required>
        </div>
        <div class="col-md-2">
            <button type="button" class="btn btn-outline-danger w-100" onclick="hapusBaris(this)">
                <i class="bi bi-trash"></i>
            </button>
        </div>`;
    container.appendChild(div);
    index++;
    updateHapusBtn();
}

function hapusBaris(btn) {
    btn.closest('.alat-baris').remove();
    updateHapusBtn();
}

function updateHapusBtn() {
    const rows = document.querySelectorAll('.alat-baris');
    rows.forEach(r => { r.querySelector('button').disabled = rows.length === 1; });
}
</script>
@endpush
