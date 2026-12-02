@extends('layouts.app')
@section('title', isset($facility) ? 'Edit Fasilitas' : 'Tambah Fasilitas')
@section('page-title', isset($facility) ? 'Edit Fasilitas' : 'Tambah Fasilitas')

@section('content')
<div class="page-heading">
    <div>
        <h1>{{ isset($facility) ? 'Edit Fasilitas' : 'Tambah Fasilitas' }}</h1>
        <p>Tentukan nama fasilitas dan ikon Bootstrap Icons (opsional).</p>
    </div>
    <a href="{{ route('facilities.index') }}" class="button button-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width:520px">
    <div class="card-body p-4">
        <form action="{{ isset($facility) ? route('facilities.update', $facility->id_facility) : route('facilities.store') }}" method="POST">
            @csrf
            @if(isset($facility)) @method('PUT') @endif

            <div class="mb-3">
                <label class="form-label">Nama Fasilitas *</label>
                <input type="text" name="name" class="form-control" placeholder="Contoh: WiFi, Bathtub, Mini Bar"
                       value="{{ old('name', $facility->name ?? '') }}" required>
                @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Kelas Ikon Bootstrap (opsional)</label>
                <input type="text" name="icon" class="form-control" placeholder="Contoh: bi-wifi, bi-snow, bi-tv"
                       value="{{ old('icon', $facility->icon ?? '') }}">
                <div class="form-text">Kosongkan untuk menggunakan ikon default <code>bi-check2-circle</code>.</div>
                @error('icon')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="button button-primary">Simpan</button>
                <a href="{{ route('facilities.index') }}" class="button button-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
