@extends('layouts.app')
@section('title', 'Jadwal Kereta - Jadwal Kereta Api')
@section('content')
    <section class="container py-5">
        <div class="mb-4">
            <h2 class="section-title">Jadwal Kereta Api</h2>
            <p class="text-muted mb-0">Cari berdasarkan nama kereta atau stasiun, lalu filter sesuai kelas.</p>
        </div>
        <form method="GET" action="{{ route('jadwal.index') }}" class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-md-6">
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                            placeholder="Cari nama kereta / stasiun awal / stasiun tujuan...">
                    </div>
                    <div class="col-md-3">
                        <select name="kelas" class="form-select">
                            <option value="">Semua kelas</option>
                            @foreach ($daftarKelas as $k)
                                <option value="{{ $k }}" @selected(request('kelas') === $k)>{{ $k }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button class="btn btn-navy flex-grow-1"><i class="bi bi-search me-1"></i> Cari</button>
                        @if (request()->hasAny(['q', 'kelas']))
                            <a href="{{ route('jadwal.index') }}" class="btn btn-outline-secondary">Reset</a>
                        @endif
                    </div>
                </div>
            </div>
        </form>

        <div class="row g-4">
            @forelse ($jadwal as $item)
                <div class="col-md-6 col-lg-4">
                    @include('partials.train-card', ['item' => $item])
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-1"></i> Jadwal tidak ditemukan.
                    </div>
                </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $jadwal->links('pagination::bootstrap-5') }}
        </div>
    </section>
@endsection
