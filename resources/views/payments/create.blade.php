@extends('layouts.app')
@section('title', 'Input Pembayaran')
@section('page-title', 'Input Pembayaran')

@section('content')
<div class="card border-0 shadow-sm" style="max-width:520px">
    <div class="card-body">
        @if($booking)
        <div class="alert alert-info mb-3">
            <strong>Booking: {{ $booking->booking_code }}</strong><br>
            Tamu: {{ $booking->guest->name }} | Kamar: {{ $booking->room->room_number }}<br>
            Total: <strong>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong>
        </div>
        @endif

        <form action="{{ route('payments.store') }}" method="POST">
            @csrf

            @if($booking)
                <input type="hidden" name="booking_code" value="{{ $booking->booking_code }}">
                @error('booking_code')<div class="text-danger small">{{ $message }}</div>@enderror
            @else
            <div class="mb-3">
                <label class="form-label fw-semibold">Kode Booking *</label>
                <input type="text" name="booking_code" class="form-control" placeholder="Contoh: BK-ABC123"
                       value="{{ old('booking_code') }}">
                @error('booking_code')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            @endif

            <div class="mb-3">
                <label class="form-label fw-semibold">Jumlah Bayar (Rp) *</label>
                <input type="number" name="amount" class="form-control" min="1"
                       value="{{ old('amount', $booking?->total_price) }}">
                @error('amount')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Metode Pembayaran *</label>
                <select name="payment_method" class="form-select">
                    <option value="cash"     {{ old('payment_method') === 'cash'     ? 'selected' : '' }}>Cash</option>
                    <option value="transfer" {{ old('payment_method') === 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
                    <option value="card"     {{ old('payment_method') === 'card'     ? 'selected' : '' }}>Kartu Kredit/Debit</option>
                    <option value="qris"     {{ old('payment_method') === 'qris'     ? 'selected' : '' }}>QRIS</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Tanggal Pembayaran *</label>
                <input type="datetime-local" name="payment_date" class="form-control"
                       value="{{ old('payment_date', now()->format('Y-m-d\TH:i')) }}">
                @error('payment_date')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('payments.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
