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
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
