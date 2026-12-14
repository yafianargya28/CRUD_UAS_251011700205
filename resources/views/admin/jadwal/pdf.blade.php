<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Data Jadwal Kereta Api</title>
    <style>
        @page { margin: 28px 30px; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1f2a37; }
        .kop { text-align: center; border-bottom: 3px solid #0f2a4a; padding-bottom: 8px; margin-bottom: 14px; }
        .kop h2 { margin: 0; font-size: 16px; color: #0f2a4a; letter-spacing: 1px; }
        .kop p { margin: 3px 0 0; font-size: 10px; color: #55627a; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #0f2a4a; color: #fff; padding: 6px 5px; border: 1px solid #0f2a4a; font-size: 9.5px; }
        td { padding: 5px; border: 1px solid #c9d3e0; vertical-align: middle; }
        tr:nth-child(even) td { background: #f4f7fb; }
        .c { text-align: center; }
        .r { text-align: right; }
        img.thumb { width: 78px; height: 48px; }
        .footer { margin-top: 14px; font-size: 9.5px; color: #55627a; }
    </style>
</head>

<body>
    <div class="kop">
        <h2>LAPORAN DATA JADWAL KERETA API</h2>
        <p>Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }} WIB &middot; Total data: {{ $jadwal->count() }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 24px;">No</th>
                <th style="width: 52px;">ID Jadwal</th>
                <th style="width: 86px;">Gambar</th>
                <th>Nama Kereta</th>
                <th>Stasiun Awal</th>
                <th>Stasiun Tujuan</th>
                <th>Waktu Keberangkatan</th>
                <th>Waktu Kedatangan</th>
                <th style="width: 52px;">Kelas</th>
                <th style="width: 62px;">Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($jadwal as $item)
                <tr>
                    <td class="c">{{ $loop->iteration }}</td>
                    <td class="c">JDW-{{ str_pad($item->id_jadwal, 3, '0', STR_PAD_LEFT) }}</td>
                    <td class="c">
                        @php $path = public_path(\App\Models\JadwalKereta::FOLDER_GAMBAR . '/' . $item->gambar); @endphp
                        @if (is_file($path))
                            <img class="thumb" src="{{ $path }}" alt="gambar">
                        @else
                            -
                        @endif
                    </td>
                    <td><strong>{{ $item->nama_kereta }}</strong></td>
                    <td>{{ $item->stasiun_awal }}</td>
                    <td>{{ $item->stasiun_tujuan }}</td>
                    <td>{{ $item->waktu_keberangkatan->translatedFormat('d M Y, H:i') }}</td>
                    <td>{{ $item->waktu_kedatangan->translatedFormat('d M Y, H:i') }}</td>
                    <td class="c">{{ $item->kelas }}</td>
                    <td class="r">{{ $item->harga_rupiah }}</td>
                </tr>
            @empty
                <tr><td colspan="10" class="c">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">Dokumen ini dihasilkan otomatis oleh sistem.</div>
</body>

</html>
