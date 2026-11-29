@extends('layouts.app')
@section('title', isset($guest) ? 'Edit Tamu' : 'Tambah Tamu')
@section('page-title', isset($guest) ? 'Edit Data Tamu' : 'Tambah Tamu Baru')

@section('content')
<div class="card border-0 shadow-sm" style="max-width:520px">
    <div class="card-body">
        <form action="{{ isset($guest) ? route('guests.update', $guest->id_guest) : route('guests.store') }}" method="POST">
            @csrf
            @if(isset($guest)) @method('PUT') @endif

            <div class="mb-3">
                <label class="form-label fw-semibold">NIK (16 digit) *</label>
                <input type="text" name="nik" class="form-control" maxlength="16"
                       value="{{ old('nik', $guest->nik ?? '') }}">
                @error('nik')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Lengkap *</label>
                <input type="text" name="name" class="form-control"
                       value="{{ old('name', $guest->name ?? '') }}">
                @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Telepon</label>
                <input type="text" name="phone" class="form-control"
                       value="{{ old('phone', $guest->phone ?? '') }}">
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control"
                       value="{{ old('email', $guest->email ?? '') }}">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('guests.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
