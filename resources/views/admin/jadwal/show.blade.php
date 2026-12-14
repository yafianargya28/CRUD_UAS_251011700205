@extends('admin.template')

@section('title', 'Detail Jadwal Kereta')

@section('content')
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <h5 class="fw-bold text-navy mb-0"><i class="bi bi-eye text-accent me-2"></i>Detail Jadwal Kereta</h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.jadwal.edit', $jadwal->id_jadwal) }}" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil-square me-1"></i> Ubah
                    </a>
                    <a href="{{ route('admin.jadwal.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-5">
                    <img src="{{ $jadwal->gambar_url }}" alt="{{ $jadwal->nama_kereta }}" class="img-fluid rounded-3 shadow-sm w-100">
                </div>
                <div class="col-md-7">
                    <table class="table table-borderless align-middle mb-0">
                        <tr><th style="width: 190px;">ID Jadwal</th><td>JDW-{{ str_pad($jadwal->id_jadwal, 3, '0', STR_PAD_LEFT) }}</td></tr>
                        <tr><th>Nama Kereta</th><td class="fw-semibold">{{ $jadwal->nama_kereta }}</td></tr>
                        <tr><th>Stasiun Awal</th><td>{{ $jadwal->stasiun_awal }}</td></tr>
                        <tr><th>Stasiun Tujuan</th><td>{{ $jadwal->stasiun_tujuan }}</td></tr>
                        <tr><th>Waktu Keberangkatan</th><td>{{ $jadwal->waktu_keberangkatan->translatedFormat('l, d F Y - H:i') }}</td></tr>
                        <tr><th>Waktu Kedatangan</th><td>{{ $jadwal->waktu_kedatangan->translatedFormat('l, d F Y - H:i') }}</td></tr>
                        <tr><th>Durasi</th><td>{{ $jadwal->durasi }}</td></tr>
                        <tr><th>Kelas</th><td><span class="badge kelas-{{ $jadwal->kelas }}">{{ $jadwal->kelas }}</span></td></tr>
                        <tr><th>Harga Tiket</th><td class="price-tag">{{ $jadwal->harga_rupiah }}</td></tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
