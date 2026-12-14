<?php

namespace App\Http\Controllers;

use App\Models\JadwalKereta;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JadwalKeretaController extends Controller
{
    public function index(): View
    {
        $jadwal = JadwalKereta::orderBy('id_jadwal', 'desc')->get();

        return view('admin.jadwal.index', compact('jadwal'));
    }

    public function create(): View
    {
        return view('admin.jadwal.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(
            $this->rules(gambarWajib: true),
            $this->messages(),
            $this->attributes()
        );

        $data['gambar'] = $this->simpanGambar($request->file('gambar'));

        JadwalKereta::create($data);

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Data jadwal kereta berhasil ditambahkan.');
    }

    public function show(JadwalKereta $jadwal): View
    {
        return view('admin.jadwal.show', compact('jadwal'));
    }

    public function edit(JadwalKereta $jadwal): View
    {
        return view('admin.jadwal.edit', compact('jadwal'));
    }

    public function update(Request $request, JadwalKereta $jadwal): RedirectResponse
    {
        $data = $request->validate(
            $this->rules(gambarWajib: false),
            $this->messages(),
            $this->attributes()
        );

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($jadwal->gambar);
            $data['gambar'] = $this->simpanGambar($request->file('gambar'));
        } else {
            unset($data['gambar']);
        }

        $jadwal->update($data);

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Data jadwal kereta berhasil diperbarui.');
    }

    public function destroy(JadwalKereta $jadwal): RedirectResponse
    {
        $this->hapusGambar($jadwal->gambar);
        $jadwal->delete();

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Data jadwal kereta berhasil dihapus.');
    }

    public function exportPdf()
    {
        $jadwal = JadwalKereta::orderBy('waktu_keberangkatan')->get();

        $pdf = Pdf::loadView('admin.jadwal.pdf', compact('jadwal'))
            ->setPaper('a4', 'landscape')
            ->setOption([
                'chroot' => public_path(),
                'isRemoteEnabled' => false,
            ]);

        return $pdf->stream('laporan-jadwal-kereta-api.pdf');
    }
    private function rules(bool $gambarWajib): array
    {
        return [
            'gambar' => [
                $gambarWajib ? 'required' : 'nullable',
                'image', 'mimes:jpg,jpeg,png,webp', 'max:2048',
            ],
            'nama_kereta' => ['required', 'string', 'max:100'],
            'stasiun_awal' => ['required', 'string', 'max:100'],
            'stasiun_tujuan' => ['required', 'string', 'max:100', 'different:stasiun_awal'],
            'waktu_keberangkatan' => ['required', 'date'],
            'waktu_kedatangan' => ['required', 'date', 'after:waktu_keberangkatan'],
            'kelas' => ['required', 'in:'.implode(',', JadwalKereta::KELAS)],
            'harga_tiket' => ['required', 'integer', 'min:0', 'max:100000000'],
        ];
    }

    private function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'max.string' => ':attribute maksimal :max karakter.',
            'max.file' => ':attribute maksimal :max KB.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => ':attribute harus berformat jpg, jpeg, png, atau webp.',
            'date' => ':attribute bukan tanggal/waktu yang valid.',
            'integer' => ':attribute harus berupa angka bulat.',
            'min.numeric' => ':attribute tidak boleh kurang dari :min.',
            'in' => ':attribute yang dipilih tidak valid.',
            'different' => 'Stasiun tujuan tidak boleh sama dengan stasiun awal.',
            'waktu_kedatangan.after' => 'Waktu kedatangan harus setelah waktu keberangkatan.',
        ];
    }

    private function attributes(): array
    {
        return [
            'gambar' => 'Gambar',
            'nama_kereta' => 'Nama kereta',
            'stasiun_awal' => 'Stasiun awal',
            'stasiun_tujuan' => 'Stasiun tujuan',
            'waktu_keberangkatan' => 'Waktu keberangkatan',
            'waktu_kedatangan' => 'Waktu kedatangan',
            'kelas' => 'Kelas',
            'harga_tiket' => 'Harga tiket',
        ];
    }

    private function simpanGambar($file): string
    {
        $nama = time().'_'.uniqid().'.'.$file->extension();
        $file->move(public_path(JadwalKereta::FOLDER_GAMBAR), $nama);

        return $nama;
    }

    private function hapusGambar(?string $nama): void
    {
        if (! $nama) {
            return;
        }

        $path = public_path(JadwalKereta::FOLDER_GAMBAR.'/'.$nama);
        if (! str_starts_with($nama, 'seed_') && is_file($path)) {
            @unlink($path);
        }
    }
}
