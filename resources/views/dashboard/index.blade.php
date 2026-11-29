@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
@php
    $firstName = explode(' ', trim(auth()->user()->name))[0] ?? auth()->user()->name;
    $totalRooms = max(1, (int) $stats['total_rooms']);
    $availPct = round(($stats['available_rooms'] / $totalRooms) * 100);
    $occPct = round(($stats['occupied_rooms'] / $totalRooms) * 100);
    $otherRooms = max(0, $stats['total_rooms'] - $stats['available_rooms'] - $stats['occupied_rooms']);
    $otherPct = round(($otherRooms / $totalRooms) * 100);
    $occupancyRate = $stats['total_rooms'] > 0
        ? number_format(($stats['occupied_rooms'] / $stats['total_rooms']) * 100, 1, ',', '.')
        : '0,0';
@endphp

<div class="page-heading">
    <div>
        <h1>Selamat datang, {{ $firstName }}.</h1>
        <p>Berikut kondisi hotel dan aktivitas operasional yang memerlukan perhatian hari ini.</p>
    </div>
    <span class="date-stamp">{{ now()->translatedFormat('l, d F Y') }}</span>
</div>

{{-- KPI Grid --}}
<section class="kpi-grid">
    <article class="card kpi-card teal">
        <div class="kpi-head">
            <span>Total Kamar</span>
            <span class="kpi-icon"><i class="bi bi-door-open"></i></span>
        </div>
        <p class="kpi-value">{{ $stats['total_rooms'] }}</p>
        <span class="kpi-caption">{{ $stats['available_rooms'] }} tersedia · {{ $stats['occupied_rooms'] }} terisi</span>
    </article>

    <article class="card kpi-card blue">
        <div class="kpi-head">
            <span>Kamar Tersedia</span>
            <span class="kpi-icon"><i class="bi bi-check-circle"></i></span>
        </div>
        <p class="kpi-value">{{ $stats['available_rooms'] }}</p>
        <span class="kpi-caption">Dari {{ $stats['total_rooms'] }} kamar aktif</span>
    </article>

    <article class="card kpi-card amber">
        <div class="kpi-head">
            <span>Kamar Terisi</span>
            <span class="kpi-icon"><i class="bi bi-key"></i></span>
        </div>
        <p class="kpi-value">{{ $stats['occupied_rooms'] }}</p>
        <span class="kpi-caption">Occupancy {{ $occupancyRate }}%</span>
    </article>

    <article class="card kpi-card ink">
        <div class="kpi-head">
            <span>Booking Aktif</span>
            <span class="kpi-icon"><i class="bi bi-calendar-check"></i></span>
        </div>
        <p class="kpi-value">{{ $stats['active_bookings'] }}</p>
        <span class="kpi-caption">{{ $stats['today_checkins'] }} check-in · {{ $stats['today_checkouts'] }} check-out hari ini</span>
    </article>
</section>

<section class="section-grid">
    {{-- Left Column: Recent Bookings --}}
    <div class="stack">
        <article class="card">
            <div class="card-heading">
                <div>
                    <h2>Pemesanan Terbaru</h2>
                    <p>Daftar reservasi terbaru yang masuk ke sistem.</p>
                </div>
                <a href="{{ route('bookings.index') }}" class="text-link">
                    Lihat semua <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Tamu</th>
                            <th>Kamar</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recent_bookings as $b)
                        @php
                            $gParts = preg_split('/\s+/', trim($b->guest->name));
                            $gInit = strtoupper(substr($gParts[0] ?? 'T', 0, 1) . (isset($gParts[1]) ? substr($gParts[1], 0, 1) : ''));
                            $map = ['pending'=>'warning','checked_in'=>'success','checked_out'=>'info','cancelled'=>'danger'];
                        @endphp
                        <tr>
                            <td>
                                <a href="{{ route('bookings.show', $b->id_booking) }}" class="fw-bold text-decoration-none" style="color:var(--teal);">
                                    {{ $b->booking_code }}
                                </a>
                            </td>
                            <td>
                                <div class="person-cell">
                                    <span class="mini-avatar">{{ $gInit }}</span>
                                    <span>
                                        <strong>{{ $b->guest->name }}</strong>
                                        <span>{{ $b->number_of_guests ?? 1 }} tamu</span>
                                    </span>
                                </div>
                            </td>
                            <td>
                                <strong>{{ $b->room->room_number }}</strong>
                                <div class="text-muted" style="font-size:11px;">{{ $b->room->roomType->name }}</div>
                            </td>
                            <td>{{ $b->check_in->format('d/m/Y') }}</td>
                            <td>{{ $b->check_out->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge bg-{{ $map[$b->status] ?? 'secondary' }}">{{ \App\Support\StatusLabel::format($b->status) }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada pemesanan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>
    </div>

    {{-- Right Column: Quick Actions, Room Status Bars, Revenue Summary --}}
    <aside class="stack">
        <article class="card">
            <div class="card-heading">
                <div>
                    <h2>Aksi Cepat</h2>
                    <p>Pintasan operasional utama.</p>
                </div>
            </div>
            <div class="quick-actions">
                <a href="{{ route('guests.create') }}" class="quick-action">
                    <span class="quick-icon"><i class="bi bi-person-plus"></i></span>
                    <span>
                        <strong>Tambah Tamu</strong>
                        <span>Daftarkan profil tamu baru</span>
                    </span>
                </a>
                <a href="{{ route('bookings.create') }}" class="quick-action">
                    <span class="quick-icon"><i class="bi bi-calendar-plus"></i></span>
                    <span>
                        <strong>Buat Pemesanan</strong>
                        <span>Proses reservasi &amp; check-in</span>
                    </span>
                </a>
                <a href="{{ route('bookings.index') }}" class="quick-action">
                    <span class="quick-icon"><i class="bi bi-calendar2-check"></i></span>
                    <span>
                        <strong>Kelola Pemesanan</strong>
                        <span>Lihat detail dan proses pembayaran</span>
                    </span>
                </a>
            </div>
        </article>

        <article class="card">
            <div class="card-heading">
                <div>
                    <h2>Status Kamar</h2>
                    <p>Ringkasan dari {{ $stats['total_rooms'] }} kamar.</p>
                </div>
            </div>
            <div class="room-bars">
                <div class="bar-row">
                    <span>Tersedia</span>
                    <div class="bar-track"><div class="bar-fill" style="width: {{ $availPct }}%"></div></div>
                    <strong>{{ $stats['available_rooms'] }}</strong>
                </div>
                <div class="bar-row">
                    <span>Terisi</span>
                    <div class="bar-track"><div class="bar-fill amber" style="width: {{ $occPct }}%"></div></div>
                    <strong>{{ $stats['occupied_rooms'] }}</strong>
                </div>
                <div class="bar-row">
                    <span>Lainnya</span>
                    <div class="bar-track"><div class="bar-fill ink" style="width: {{ $otherPct }}%"></div></div>
                    <strong>{{ $otherRooms }}</strong>
                </div>
            </div>
        </article>

        <article class="card">
            <div class="card-heading">
                <div>
                    <h2>Ringkasan Pendapatan</h2>
                    <p>Pembayaran berstatus lunas.</p>
                </div>
                <a href="{{ route('payments.index') }}" class="text-link">
                    Lihat semua <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>
            <div class="quick-actions" style="padding-top:14px;">
                <div class="payment-mini">
                    <span class="quick-icon"><i class="bi bi-cash-stack"></i></span>
                    <span>
                        <strong>Rp {{ number_format($stats['revenue_today'], 0, ',', '.') }}</strong>
                        <span>Pendapatan Hari Ini</span>
                    </span>
                    <span class="badge bg-success">Hari Ini</span>
                </div>
                <div class="payment-mini">
                    <span class="quick-icon"><i class="bi bi-graph-up-arrow"></i></span>
                    <span>
                        <strong>Rp {{ number_format($stats['revenue_month'], 0, ',', '.') }}</strong>
                        <span>Pendapatan Bulan Ini</span>
                    </span>
                    <span class="badge bg-info">Bulan Ini</span>
                </div>
            </div>
        </article>
    </aside>
</section>
@endsection
