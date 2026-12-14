<div class="card train-card h-100">
    <div class="thumb">
        <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_kereta }}" loading="lazy">
        <span class="badge kelas-badge kelas-{{ $item->kelas }}">{{ $item->kelas }}</span>
    </div>
    <div class="card-body d-flex flex-column">
        <h5 class="fw-bold text-navy mb-3">
            <i class="bi bi-train-front text-accent me-1"></i> {{ $item->nama_kereta }}
        </h5>

        <div class="route-line mb-2">
            <span class="dot"></span>
            <span class="line"></span>
            <i class="bi bi-train-lightrail-front train"></i>
            <span class="line"></span>
            <span class="dot" style="background: var(--accent);"></span>
        </div>
        <div class="d-flex justify-content-between small fw-semibold mb-3">
            <span>{{ $item->stasiun_awal }}</span>
            <span class="text-end">{{ $item->stasiun_tujuan }}</span>
        </div>

        <div class="d-flex justify-content-between mb-3">
            <div>
                <div class="time-big">{{ $item->waktu_keberangkatan->format('H:i') }}</div>
                <small class="text-muted">{{ $item->waktu_keberangkatan->translatedFormat('d M Y') }}</small>
            </div>
            <div class="text-center align-self-center">
                <small class="text-muted"><i class="bi bi-clock me-1"></i>{{ $item->durasi }}</small>
            </div>
            <div class="text-end">
                <div class="time-big">{{ $item->waktu_kedatangan->format('H:i') }}</div>
                <small class="text-muted">{{ $item->waktu_kedatangan->translatedFormat('d M Y') }}</small>
            </div>
        </div>

        <div class="mt-auto d-flex justify-content-between align-items-center">
            <span class="price-tag">{{ $item->harga_rupiah }}</span>
            <a href="{{ route('jadwal.show', $item->id_jadwal) }}" class="btn btn-sm btn-navy rounded-pill px-3">
                Detail <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</div>
