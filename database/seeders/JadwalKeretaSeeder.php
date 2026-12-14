<?php

namespace Database\Seeders;

use App\Models\JadwalKereta;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class JadwalKeretaSeeder extends Seeder
{
    public function run(): void
    {
        if (JadwalKereta::count() > 0) {
            return;
        }

        $besok = Carbon::tomorrow();

        $data = [
            ['kereta-1.jpg', 'Argo Parahyangan', 'Gambir', 'Bandung', '05:30', 0, '08:55', 0, 'Eksekutif', 150000],
            ['kereta-2.jpg', 'Argo Bromo Anggrek', 'Gambir', 'Surabaya Pasar Turi', '20:30', 0, '05:00', 1, 'Eksekutif', 580000],
            ['kereta-3.jpg', 'Taksaka', 'Gambir', 'Yogyakarta', '08:45', 0, '16:10', 0, 'Eksekutif', 420000],
            ['kereta-4.jpg', 'Gajayana', 'Gambir', 'Malang', '17:30', 0, '07:30', 1, 'Eksekutif', 640000],
            ['kereta-5.jpg', 'Serayu', 'Pasar Senen', 'Purwokerto', '07:00', 0, '13:45', 0, 'Ekonomi', 100000],
            ['kereta-6.jpg', 'Kertajaya', 'Pasar Senen', 'Surabaya Pasar Turi', '16:45', 0, '04:30', 1, 'Ekonomi', 270000],
            ['kereta-7.jpg', 'Lodaya', 'Bandung', 'Solo Balapan', '07:20', 0, '15:40', 0, 'Bisnis', 350000],
            ['kereta-8.jpg', 'Argo Lawu', 'Gambir', 'Solo Balapan', '20:45', 0, '05:00', 1, 'Eksekutif', 560000],
        ];

        foreach ($data as [$gambar, $nama, $awal, $tujuan, $berangkat, , $tiba, $tambahHari, $kelas, $harga]) {
            JadwalKereta::create([
                'gambar' => $gambar,
                'nama_kereta' => $nama,
                'stasiun_awal' => $awal,
                'stasiun_tujuan' => $tujuan,
                'waktu_keberangkatan' => $besok->copy()->setTimeFromTimeString($berangkat),
                'waktu_kedatangan' => $besok->copy()->addDays($tambahHari)->setTimeFromTimeString($tiba),
                'kelas' => $kelas,
                'harga_tiket' => $harga,
            ]);
        }
    }
}
