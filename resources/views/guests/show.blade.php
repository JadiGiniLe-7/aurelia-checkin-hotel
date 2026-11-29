@extends('layouts.app')
@section('title', 'Detail Tamu')
@section('page-title', 'Detail Tamu')

@section('content')
<div class="page-heading">
    <div>
        <h1>{{ $guest->name }}</h1>
        <p>Profil tamu &amp; riwayat pemesanan kamar.</p>
    </div>
    <a href="{{ route('guests.index') }}" class="button button-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center py-4">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                     style="width:74px;height:74px;font-size:24px;font-family:'Playfair Display',Georgia,serif;background:#cce9e5;color:#146c68;border:5px solid #eff9f7;">
                    {{ strtoupper(substr($guest->name, 0, 1)) }}
                </div>
                <h5 class="mb-1" style="font-family:'Playfair Display',Georgia,serif;color:var(--navy);">{{ $guest->name }}</h5>
                <div class="text-muted small mb-3">NIK: {{ $guest->nik }}</div>
                <div class="summary-list text-start px-2 mt-3">
                    <div class="summary-row"><span>Telepon</span><strong>{{ $guest->phone ?: '-' }}</strong></div>
                    <div class="summary-row"><span>Email</span><strong>{{ $guest->email ?: '-' }}</strong></div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('guests.edit', $guest->id_guest) }}" class="button button-primary button-wide">
                        <i class="bi bi-pencil-square"></i> Edit Data
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-heading">
                <div>
                    <h2>Riwayat Pemesanan</h2>
                    <p>Daftar seluruh reservasi yang pernah dibuat tamu ini.</p>
                </div>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>Kode</th><th>Kamar</th><th>Check-in</th><th>Check-out</th><th>Total</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse($guest->bookings as $b)
                        <tr>
                            <td><a href="{{ route('bookings.show', $b->id_booking) }}" class="fw-bold text-decoration-none" style="color:var(--teal);">{{ $b->booking_code }}</a></td>
                            <td><strong>{{ $b->room->room_number }}</strong></td>
                            <td>{{ $b->check_in->format('d/m/Y') }}</td>
                            <td>{{ $b->check_out->format('d/m/Y') }}</td>
                            <td><strong>Rp {{ number_format($b->total_price, 0, ',', '.') }}</strong></td>
                            <td>
                                @php $map=['pending'=>'warning','checked_in'=>'success','checked_out'=>'info','cancelled'=>'danger']; @endphp
                                <span class="badge bg-{{ $map[$b->status]??'secondary' }}">{{ \App\Support\StatusLabel::format($b->status) }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada riwayat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
