@extends('layouts.app')
@section('title', 'Beranda - Jadwal Kereta Api')
@section('content')

    <section class="hero">
        <div class="container position-relative">
            <div class="row">
                <div class="col-lg-7">
                    <span class="badge rounded-pill bg-warning text-dark mb-3 px-3 py-2">
                        <i class="bi bi-stars me-1"></i> Informasi perjalanan kereta api
                    </span>
                    <h1 class="mb-3">Rencanakan perjalananmu <span class="text-accent">dengan kereta api indonesia</span></h1>
                    <p class="lead mb-4">
                        Lihat jadwal keberangkatan, stasiun tujuan, durasi perjalanan, kelas, dan harga tiket
                        dalam satu tempat, cepat, jelas, dan selalu diperbarui.
                    </p>
                    <a href="{{ route('jadwal.index') }}" class="btn btn-accent btn-lg rounded-pill px-4">
                        <i class="bi bi-calendar2-week me-2"></i> Lihat Semua Jadwal
                    </a>
                </div>
            </div>
            <i class="bi bi-train-front-fill hero-icon"></i>
        </div>
    </section>
    <div class="container">
        <div class="card search-card">
            <div class="card-body p-4">
                <form action="{{ route('jadwal.index') }}" method="GET" class="row g-3 align-items-end">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-navy">Cari kereta / stasiun</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                            <input type="text" name="q" class="form-control" placeholder="Contoh: Gambir, Bandung, Taksaka">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold text-navy">Kelas</label>
                        <select name="kelas" class="form-select form-select-lg">
                            <option value="">Semua kelas</option>
                            @foreach (\App\Models\JadwalKereta::KELAS as $k)
                                <option value="{{ $k }}">{{ $k }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 d-grid">
                        <button class="btn btn-navy btn-lg" type="submit">
                            <i class="bi bi-search me-1"></i> Cari Jadwal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <section class="container mt-5">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="stat-box d-flex align-items-center gap-3">
                    <span class="stat-icon"><i class="bi bi-calendar-check"></i></span>
                    <div><h3>{{ $statistik['jadwal'] }}</h3><span class="text-muted">Jadwal tersedia</span></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-box d-flex align-items-center gap-3">
                    <span class="stat-icon"><i class="bi bi-train-front"></i></span>
                    <div><h3>{{ $statistik['kereta'] }}</h3><span class="text-muted">Nama kereta</span></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-box d-flex align-items-center gap-3">
                    <span class="stat-icon"><i class="bi bi-geo-alt"></i></span>
                    <div><h3>{{ $statistik['stasiun'] }}</h3><span class="text-muted">Stasiun terlayani</span></div>
                </div>
            </div>
        </div>
    </section>
    <section class="container mt-5 pt-3">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-4">
            <h2 class="section-title mb-0">Jadwal Keberangkatan</h2>
            <a href="{{ route('jadwal.index') }}" class="fw-semibold text-decoration-none text-accent">
                Lihat semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="row g-4">
            @forelse ($unggulan as $item)
                <div class="col-md-6 col-lg-4">
                    @include('partials.train-card', ['item' => $item])
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info mb-0">Belum ada data jadwal kereta.</div>
                </div>
            @endforelse
        </div>
    </section>
    <section class="container mt-5 pt-3">
        <h2 class="section-title mb-4">Kenapa Kereta Api?</h2>
        <div class="row g-3">
            <div class="col-6 col-lg-3">
                <div class="feature"><i class="bi bi-clock-history"></i><h6 class="fw-bold mt-2">Tepat Waktu</h6>
                    <small class="text-muted">Jadwal jelas dengan estimasi durasi perjalanan.</small></div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="feature"><i class="bi bi-shield-check"></i><h6 class="fw-bold mt-2">Aman</h6>
                    <small class="text-muted">Moda transportasi dengan jalur khusus.</small></div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="feature"><i class="bi bi-cash-coin"></i><h6 class="fw-bold mt-2">Terjangkau</h6>
                    <small class="text-muted">Pilihan kelas sesuai kebutuhan dan anggaran.</small></div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="feature"><i class="bi bi-tree"></i><h6 class="fw-bold mt-2">Ramah Lingkungan</h6>
                    <small class="text-muted">Emisi per penumpang lebih rendah.</small></div>
            </div>
        </div>
    </section>

@endsection
