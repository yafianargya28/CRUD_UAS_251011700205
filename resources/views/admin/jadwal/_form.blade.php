@php
    $editing = isset($jadwal);
    $fmt = fn ($v) => $v ? $v->format('Y-m-d\TH:i') : '';
@endphp

<div class="row g-3">
    <div class="col-12">
        <label class="form-label fw-semibold">Gambar @unless ($editing)<span class="text-danger">*</span>@endunless</label>
        <div class="d-flex flex-wrap gap-3 align-items-start">
            <img id="preview" alt="Pratinjau gambar" class="img-thumbnail {{ $editing ? '' : 'd-none' }}"
                style="width: 240px; height: 150px; object-fit: cover;"
                src="{{ $editing ? $jadwal->gambar_url : '' }}">
            <div class="flex-grow-1" style="min-width: 240px;">
                <input type="file" name="gambar" id="gambar" accept="image/*"
                    class="form-control @error('gambar') is-invalid @enderror">
                @error('gambar')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text">Format JPG/PNG/WEBP, maksimal 2 MB.{{ $editing ? ' Kosongkan jika tidak ingin mengganti gambar.' : '' }}</div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Nama Kereta <span class="text-danger">*</span></label>
        <input type="text" name="nama_kereta" value="{{ old('nama_kereta', $jadwal->nama_kereta ?? '') }}"
            class="form-control @error('nama_kereta') is-invalid @enderror" placeholder="Contoh: Argo Parahyangan">
        @error('nama_kereta') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label fw-semibold">Kelas <span class="text-danger">*</span></label>
        <select name="kelas" class="form-select @error('kelas') is-invalid @enderror">
            @foreach (\App\Models\JadwalKereta::KELAS as $k)
                <option value="{{ $k }}" @selected(old('kelas', $jadwal->kelas ?? 'Ekonomi') === $k)>{{ $k }}</option>
            @endforeach
        </select>
        @error('kelas') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label fw-semibold">Harga Tiket (Rp) <span class="text-danger">*</span></label>
        <input type="number" min="0" name="harga_tiket" value="{{ old('harga_tiket', $jadwal->harga_tiket ?? '') }}"
            class="form-control @error('harga_tiket') is-invalid @enderror" placeholder="150000">
        @error('harga_tiket') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Stasiun Awal <span class="text-danger">*</span></label>
        <input type="text" name="stasiun_awal" value="{{ old('stasiun_awal', $jadwal->stasiun_awal ?? '') }}"
            class="form-control @error('stasiun_awal') is-invalid @enderror" placeholder="Contoh: Gambir">
        @error('stasiun_awal') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Stasiun Tujuan <span class="text-danger">*</span></label>
        <input type="text" name="stasiun_tujuan" value="{{ old('stasiun_tujuan', $jadwal->stasiun_tujuan ?? '') }}"
            class="form-control @error('stasiun_tujuan') is-invalid @enderror" placeholder="Contoh: Bandung">
        @error('stasiun_tujuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Waktu Keberangkatan <span class="text-danger">*</span></label>
        <input type="datetime-local" name="waktu_keberangkatan"
            value="{{ old('waktu_keberangkatan', $fmt($jadwal->waktu_keberangkatan ?? null)) }}"
            class="form-control @error('waktu_keberangkatan') is-invalid @enderror">
        @error('waktu_keberangkatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Waktu Kedatangan <span class="text-danger">*</span></label>
        <input type="datetime-local" name="waktu_kedatangan"
            value="{{ old('waktu_kedatangan', $fmt($jadwal->waktu_kedatangan ?? null)) }}"
            class="form-control @error('waktu_kedatangan') is-invalid @enderror">
        @error('waktu_kedatangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<hr class="my-4">

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-accent px-4">
        <i class="bi bi-save me-1"></i> {{ $editing ? 'Simpan Perubahan' : 'Simpan' }}
    </button>
    <a href="{{ route('admin.jadwal.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>

@push('scripts')
    <script>
        document.getElementById('gambar').addEventListener('change', function (e) {
            const file = e.target.files[0];
            const preview = document.getElementById('preview');
            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.classList.remove('d-none');
            }
        });
    </script>
@endpush
