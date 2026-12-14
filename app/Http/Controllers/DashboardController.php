<?php

namespace App\Http\Controllers;

use App\Models\JadwalKereta;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.home', [
            'total' => JadwalKereta::count(),
            'perKelas' => JadwalKereta::selectRaw('kelas, count(*) as jumlah')
                ->groupBy('kelas')->pluck('jumlah', 'kelas'),
            'terbaru' => JadwalKereta::orderBy('id_jadwal', 'desc')->take(5)->get(),
        ]);
    }
}
