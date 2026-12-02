@extends('layouts.app')
@section('title', 'Detail Kamar ' . $room->room_number)
@section('page-title', 'Detail Kamar ' . $room->room_number)

@section('content')
@php
    $statusMap = ['available' => 'success', 'occupied' => 'danger', 'maintenance' => 'warning'];
    $roomFacilities = $room->roomFacilities->pluck('facility')->filter();
@endphp

<div class="page-heading">
    <div>
        <h1>Kamar {{ $room->room_number }}</h1>
        <p>{{ $room->roomType->name }} · Kapasitas {{ $room->roomType->capacity }} orang</p>
    </div>
    <div class="d-flex gap-2">
        @if($room->status === 'available')
            <a href="{{ route('bookings.create', ['room_id' => $room->id_room]) }}" class="button button-primary">
                <i class="bi bi-calendar-plus"></i> Booking Kamar Ini
            </a>
        @endif
        @can('rooms.edit')
            <a href="{{ route('rooms.edit', $room->id_room) }}" class="button button-secondary">
                <i class="bi bi-pencil-square"></i> Edit Kamar
            </a>
        @endcan
        <a href="{{ route('rooms.index') }}" class="button button-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-5">
        <div class="card mb-4">
            <div class="card-heading">
                <div>
                    <h2>Informasi Kamar</h2>
                    <p>Detail tipe, tarif, dan ketersediaan.</p>
                </div>
                <span class="badge bg-{{ $statusMap[$room->status] ?? 'secondary' }}">
                    {{ \App\Support\StatusLabel::format($room->status) }}
                </span>
            </div>
            <div class="card-body p-4">
                <div class="summary-list">
                    <div class="summary-row"><span>Nomor Kamar</span><strong>{{ $room->room_number }}</strong></div>
                    <div class="summary-row"><span>Tipe Kamar</span><strong>{{ $room->roomType->name }}</strong></div>
                    <div class="summary-row"><span>Kapasitas</span><strong>{{ $room->roomType->capacity }} orang</strong></div>
                    <div class="summary-row">
                        <span>Harga / Malam</span>
                        <strong style="color:var(--teal);font-size:15px;">Rp {{ number_format($room->roomType->price_per_night, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-heading">
                <div>
                    <h2>Fasilitas Kamar</h2>
                    <p>Daftar fasilitas yang tersedia di kamar {{ $room->room_number }}.</p>
                </div>
                <span class="badge bg-info">{{ $roomFacilities->count() }} fasilitas</span>
            </div>
            <div class="card-body p-4">
                @if($roomFacilities->isEmpty())
                    <div class="info-callout">
                        <i class="bi bi-info-circle"></i>
                        <span>Belum ada fasilitas yang terdaftar untuk kamar ini.</span>
                    </div>
                @else
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($roomFacilities as $facility)
                            <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 border"
                                 style="border-color:var(--line) !important;background:var(--canvas);">
                                <i class="bi {{ $facility->icon ?: 'bi-check2-circle' }}" style="color:var(--teal);font-size:15px;"></i>
                                <span class="fw-semibold" style="font-size:13px;">{{ $facility->name }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card">
            <div class="card-heading">
                <div>
                    <h2>Riwayat Pemesanan Kamar</h2>
                    <p>5 pemesanan terakhir untuk kamar {{ $room->room_number }}.</p>
                </div>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>Kode</th><th>Tamu</th><th>Check-in</th><th>Check-out</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse($room->bookings as $b)
                        @php $bMap = ['pending'=>'warning','checked_in'=>'success','checked_out'=>'info','cancelled'=>'danger']; @endphp
                        <tr>
                            <td><a href="{{ route('bookings.show', $b->id_booking) }}" class="fw-bold text-decoration-none" style="color:var(--teal);">{{ $b->booking_code }}</a></td>
                            <td>{{ $b->guest->name }}</td>
                            <td>{{ $b->check_in->format('d/m/Y') }}</td>
                            <td>{{ $b->check_out->format('d/m/Y') }}</td>
                            <td><span class="badge bg-{{ $bMap[$b->status] ?? 'secondary' }}">{{ $b->status }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada riwayat pemesanan untuk kamar ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
