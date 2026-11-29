@extends('layouts.app')
@section('title', isset($roomType) ? 'Edit Tipe Kamar' : 'Tambah Tipe Kamar')
@section('page-title', isset($roomType) ? 'Edit Tipe Kamar' : 'Tambah Tipe Kamar')

@section('content')
<div class="card border-0 shadow-sm" style="max-width:480px">
    <div class="card-body">
        <form action="{{ isset($roomType) ? route('room-types.update', $roomType->id_room_type) : route('room-types.store') }}" method="POST">
            @csrf
            @if(isset($roomType)) @method('PUT') @endif

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Tipe *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $roomType->name ?? '') }}">
                @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kapasitas (Orang) *</label>
                <input type="number" name="capacity" class="form-control" min="1" max="20" value="{{ old('capacity', $roomType->capacity ?? 2) }}">
                @error('capacity')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Harga per Malam (Rp) *</label>
                <input type="number" name="price_per_night" class="form-control" min="0" value="{{ old('price_per_night', $roomType->price_per_night ?? '') }}">
                @error('price_per_night')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('room-types.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
