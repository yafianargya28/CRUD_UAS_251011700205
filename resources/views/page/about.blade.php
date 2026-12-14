@extends('layouts.app')
@section('title', 'Tentang - Jadwal Kereta Api')
@section('content')
    <section class="container py-5">
        <h2 class="section-title mb-4">Tentang Aplikasi</h2>
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm" style="border-radius: 18px;">
                    <div class="card-body p-4">
                        <p>
                            <strong>Jadwal Kereta Api</strong> adalah aplikasi web yang menampilkan informasi jadwal
                            perjalanan kereta api: nama kereta, stasiun awal, stasiun tujuan, waktu keberangkatan,
                            waktu kedatangan, kelas, serta harga tiket.
                        </p>
                        <p>
                            Halaman depan dapat diakses oleh siapa saja tanpa login. Pengelolaan data
                            (tambah, lihat, ubah, hapus, dan export laporan PDF) dilakukan oleh admin melalui halaman
                            khusus yang dilindungi login.
                        </p>
                        <p class="mb-0 text-muted small">
                            Catatan: data pada aplikasi ini merupakan data contoh untuk keperluan Ujian Akhir Semester
                            dan tidak mewakili jadwal resmi.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm" style="border-radius: 18px;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-navy mb-3">Teknologi</h5>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-accent me-2"></i>Laravel (Blade, Eloquent, Validation)</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-accent me-2"></i>Bootstrap 5 &amp; Bootstrap Icons</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-accent me-2"></i>DataTables &amp; jQuery</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-accent me-2"></i>DomPDF (export laporan PDF)</li>
                            <li><i class="bi bi-check-circle-fill text-accent me-2"></i>MySQL</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
