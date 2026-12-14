@extends('admin.template')

@section('title', 'Ubah Jadwal Kereta')

@section('content')
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h5 class="fw-bold text-navy mb-4"><i class="bi bi-pencil-square text-accent me-2"></i>Ubah Data Jadwal Kereta</h5>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong><i class="bi bi-exclamation-triangle me-1"></i> Data belum valid:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.jadwal.update', $jadwal->id_jadwal) }}" method="POST"
                enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')
                @include('admin.jadwal._form', ['jadwal' => $jadwal])
            </form>
        </div>
    </div>
@endsection
