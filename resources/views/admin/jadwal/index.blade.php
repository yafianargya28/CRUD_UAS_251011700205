@extends('admin.template')

@section('title', 'Data Jadwal Kereta')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-navy mb-1">Kelola Data Jadwal Kereta Api</h4>
            <p class="text-muted mb-0">Tambah, lihat, ubah, dan hapus data jadwal kereta api.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.jadwal.pdf') }}" target="_blank" class="btn btn-outline-danger">
                <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
            </a>
            <a href="{{ route('admin.jadwal.create') }}" class="btn btn-accent">
                <i class="bi bi-plus-circle me-1"></i> Tambah Jadwal
            </a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table id="tb_jadwal" class="table table-hover align-middle w-100">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>ID Jadwal</th>
                            <th>Gambar</th>
                            <th>Nama Kereta</th>
                            <th>Stasiun Awal</th>
                            <th>Stasiun Tujuan</th>
                            <th>Waktu Keberangkatan</th>
                            <th>Waktu Kedatangan</th>
                            <th>Kelas</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($jadwal as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>JDW-{{ str_pad($item->id_jadwal, 3, '0', STR_PAD_LEFT) }}</td>
                                <td>
                                    <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_kereta }}" class="img-thumb">
                                </td>
                                <td class="fw-semibold">{{ $item->nama_kereta }}</td>
                                <td>{{ $item->stasiun_awal }}</td>
                                <td>{{ $item->stasiun_tujuan }}</td>
                                <td data-order="{{ $item->waktu_keberangkatan->timestamp }}">
                                    {{ $item->waktu_keberangkatan->translatedFormat('d M Y, H:i') }}
                                </td>
                                <td data-order="{{ $item->waktu_kedatangan->timestamp }}">
                                    {{ $item->waktu_kedatangan->translatedFormat('d M Y, H:i') }}
                                </td>
                                <td><span class="badge kelas-{{ $item->kelas }}">{{ $item->kelas }}</span></td>
                                <td class="text-center text-nowrap">
                                    <a href="{{ route('admin.jadwal.show', $item->id_jadwal) }}" class="btn btn-sm btn-info text-white" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.jadwal.edit', $item->id_jadwal) }}" class="btn btn-sm btn-warning" title="Ubah">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('admin.jadwal.destroy', $item->id_jadwal) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus data jadwal ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            $('#tb_jadwal').DataTable({
                autoWidth: false,
                pageLength: 10,
                order: [],
                columnDefs: [{ orderable: false, targets: [2, 9] }],
                language: {
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data',
                    zeroRecords: 'Data tidak ditemukan',
                    emptyTable: 'Belum ada data jadwal kereta',
                    paginate: { first: 'Pertama', last: 'Terakhir', next: 'Selanjutnya', previous: 'Sebelumnya' }
                }
            });
        });
    </script>
@endpush
