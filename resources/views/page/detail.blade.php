@extends('layouts.app')
@section('title', $jadwal->nama_kereta . ' - Jadwal Kereta Api')
@section('content')
    <section class="container py-5">
        <a href="{{ route('jadwal.index') }}" class="btn btn-outline-secondary btn-sm mb-4">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar jadwal
        </a>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 18px;">
                    <img src="{{ $jadwal->gambar_url }}" alt="{{ $jadwal->nama_kereta }}" class="w-100"
                        style="max-height: 460px; object-fit: cover;">
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 18px;">
                    <div class="card-body p-4">
                        <span class="badge kelas-{{ $jadwal->kelas }} mb-2">{{ $jadwal->kelas }}</span>
                        <h2 class="fw-bold text-navy">{{ $jadwal->nama_kereta }}</h2>
                        <p class="text-muted">ID Jadwal #{{ $jadwal->id_jadwal }}</p>

                        <div class="d-flex gap-3 mb-3">
                            <div class="text-center">
                                <i class="bi bi-circle text-accent"></i>
                                <div style="width:2px;height:62px;background:#c4cfdd;margin:2px auto;"></div>
                                <i class="bi bi-geo-alt-fill text-accent"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="mb-3">
                                    <div class="fw-bold">{{ $jadwal->stasiun_awal }}</div>
                                    <small class="text-muted">
                                        Berangkat {{ $jadwal->waktu_keberangkatan->translatedFormat('l, d F Y') }}
                                        pukul <strong>{{ $jadwal->waktu_keberangkatan->format('H:i') }}</strong>
                                    </small>
                                </div>
                                <div>
                                    <div class="fw-bold">{{ $jadwal->stasiun_tujuan }}</div>
                                    <small class="text-muted">
                                        Tiba {{ $jadwal->waktu_kedatangan->translatedFormat('l, d F Y') }}
                                        pukul <strong>{{ $jadwal->waktu_kedatangan->format('H:i') }}</strong>
                                    </small>
                                </div>
                            </div>
                        </div>

                        <ul class="list-group list-group-flush mb-3">
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span class="text-muted"><i class="bi bi-clock me-2"></i>Durasi perjalanan</span>
                                <strong>{{ $jadwal->durasi }}</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span class="text-muted"><i class="bi bi-ticket-perforated me-2"></i>Kelas</span>
                                <strong>{{ $jadwal->kelas }}</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span class="text-muted"><i class="bi bi-cash-coin me-2"></i>Harga tiket</span>
                                <strong class="price-tag fs-5">{{ $jadwal->harga_rupiah }}</strong>
                            </li>
                        </ul>

                        <a href="{{ route('jadwal.index', ['q' => $jadwal->stasiun_tujuan]) }}"
                            class="btn btn-accent w-100">
                            <i class="bi bi-search me-1"></i> Cari jadwal ke {{ $jadwal->stasiun_tujuan }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
