@extends('layouts.app')
@section('title', 'Edit Pemesanan')
@section('page-title', 'Edit Pemesanan: ' . $booking->booking_code)

@section('content')
<div class="card border-0 shadow-sm" style="max-width:720px">
    <div class="card-body">
        <form action="{{ route('bookings.update', $booking->id_booking) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Tamu</label>
                <input type="text" class="form-control" value="{{ $booking->guest->name }} (NIK: {{ $booking->guest->nik }})" disabled>
                <input type="hidden" name="id_guest" value="{{ $booking->id_guest }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kamar <span class="text-danger">*</span></label>
                <select name="id_room" class="form-select" id="room-select">
                    @foreach($rooms as $room)
                        <option value="{{ $room->id_room }}"
                            data-price="{{ $room->roomType->price_per_night }}"
                            {{ old('id_room', $booking->id_room) == $room->id_room ? 'selected' : '' }}>
                            {{ $room->room_number }} - {{ $room->roomType->name }}
                            (Rp {{ number_format($room->roomType->price_per_night, 0, ',', '.') }}/malam)
                        </option>
                    @endforeach
                </select>
                @error('id_room')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Check-in <span class="text-danger">*</span></label>
                    <input type="date" name="check_in" class="form-control" id="check_in"
                           value="{{ old('check_in', $booking->check_in->format('Y-m-d')) }}">
                    @error('check_in')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Check-out <span class="text-danger">*</span></label>
                    <input type="date" name="check_out" class="form-control" id="check_out"
                           value="{{ old('check_out', $booking->check_out->format('Y-m-d')) }}">
                    @error('check_out')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Jumlah Tamu</label>
                <input type="number" name="number_of_guests" class="form-control"
                       value="{{ old('number_of_guests', $booking->number_of_guests) }}" min="1" max="20">
                @error('number_of_guests')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="{{ route('bookings.show', $booking->id_booking) }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
