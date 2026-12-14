@extends('admin.template')

@section('title', 'Tambah Jadwal Kereta')

@section('content')
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h5 class="fw-bold text-navy mb-4"><i class="bi bi-plus-circle text-accent me-2"></i>Tambah Data Jadwal Kereta</h5>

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

            <form action="{{ route('admin.jadwal.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                @include('admin.jadwal._form')
            </form>
        </div>
    </div>
@endsection
