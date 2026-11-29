@extends('layouts.app')
@section('title', isset($room) ? 'Edit Kamar' : 'Tambah Kamar')
@section('page-title', isset($room) ? 'Edit Kamar' : 'Tambah Kamar')

@section('content')
<div class="card border-0 shadow-sm" style="max-width:480px">
    <div class="card-body">
        <form action="{{ isset($room) ? route('rooms.update', $room->id_room) : route('rooms.store') }}" method="POST">
            @csrf
            @if(isset($room)) @method('PUT') @endif

            <div class="mb-3">
                <label class="form-label fw-semibold">Nomor Kamar *</label>
                <input type="text" name="room_number" class="form-control" value="{{ old('room_number', $room->room_number ?? '') }}">
                @error('room_number')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Tipe Kamar *</label>
                <select name="id_room_type" class="form-select">
                    <option value="">-- Pilih --</option>
                    @foreach($roomTypes as $rt)
                        <option value="{{ $rt->id_room_type }}"
                            {{ old('id_room_type', $room->id_room_type ?? '') == $rt->id_room_type ? 'selected' : '' }}>
                            {{ $rt->name }} (Rp {{ number_format($rt->price_per_night, 0, ',', '.') }}/malam)
                        </option>
                    @endforeach
                </select>
                @error('id_room_type')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Status *</label>
                <select name="status" class="form-select">
                    <option value="available" {{ old('status', $room->status ?? 'available') === 'available' ? 'selected' : '' }}>Available</option>
                    <option value="occupied"  {{ old('status', $room->status ?? '') === 'occupied'  ? 'selected' : '' }}>Occupied</option>
                    <option value="maintenance" {{ old('status', $room->status ?? '') === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                </select>
                @error('status')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('rooms.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
