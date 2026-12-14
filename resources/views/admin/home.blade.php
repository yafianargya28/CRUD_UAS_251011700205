@extends('admin.template')

@section('title', 'Dashboard')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stat-card bg-grad-navy">
                <small class="opacity-75">Total Jadwal</small>
                <h2>{{ $total }}</h2>
                <i class="bi bi-calendar2-week fs-3 opacity-50"></i>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card bg-grad-green">
                <small class="opacity-75">Kelas Ekonomi</small>
                <h2>{{ $perKelas['Ekonomi'] ?? 0 }}</h2>
                <i class="bi bi-ticket-perforated fs-3 opacity-50"></i>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card bg-grad-orange">
                <small class="opacity-75">Kelas Bisnis</small>
                <h2>{{ $perKelas['Bisnis'] ?? 0 }}</h2>
                <i class="bi bi-briefcase fs-3 opacity-50"></i>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card bg-grad-purple">
                <small class="opacity-75">Eksekutif &amp; Priority</small>
                <h2>{{ ($perKelas['Eksekutif'] ?? 0) + ($perKelas['Priority'] ?? 0) }}</h2>
                <i class="bi bi-star fs-3 opacity-50"></i>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <h5 class="fw-bold text-navy mb-0">Data Terbaru</h5>
                <a href="{{ route('admin.jadwal.create') }}" class="btn btn-accent btn-sm">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Jadwal
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Kereta</th>
                            <th>Rute</th>
                            <th>Berangkat</th>
                            <th>Kelas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($terbaru as $item)
                            <tr>
                                <td class="fw-semibold">{{ $item->nama_kereta }}</td>
                                <td>{{ $item->stasiun_awal }} <i class="bi bi-arrow-right text-accent"></i> {{ $item->stasiun_tujuan }}</td>
                                <td>{{ $item->waktu_keberangkatan->translatedFormat('d M Y, H:i') }}</td>
                                <td><span class="badge kelas-{{ $item->kelas }}">{{ $item->kelas }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
