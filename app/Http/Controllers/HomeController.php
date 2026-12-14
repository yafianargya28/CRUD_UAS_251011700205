<?php

namespace App\Http\Controllers;

use App\Models\JadwalKereta;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Frontend (halaman publik): dapat diakses tanpa login.
 */
class HomeController extends Controller
{
    public function index(): View
    {
        $unggulan = JadwalKereta::orderBy('waktu_keberangkatan')->take(6)->get();

        $statistik = [
            'jadwal' => JadwalKereta::count(),
            'kereta' => JadwalKereta::distinct()->count('nama_kereta'),
            'stasiun' => JadwalKereta::pluck('stasiun_awal')
                ->merge(JadwalKereta::pluck('stasiun_tujuan'))
                ->unique()->count(),
        ];

        return view('page.home', compact('unggulan', 'statistik'));
    }

    public function jadwal(Request $request): View
    {
        $jadwal = JadwalKereta::query()
            ->cari($request->query('q'))
            ->when($request->query('kelas'), fn ($q, $kelas) => $q->where('kelas', $kelas))
            ->orderBy('waktu_keberangkatan')
            ->paginate(6)
            ->withQueryString();

        return view('page.jadwal', [
            'jadwal' => $jadwal,
            'daftarKelas' => JadwalKereta::KELAS,
        ]);
    }

    public function detail(JadwalKereta $jadwal): View
    {
        return view('page.detail', compact('jadwal'));
    }

    public function about(): View
    {
        return view('page.about');
    }
}
