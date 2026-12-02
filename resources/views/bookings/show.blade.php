@extends('layouts.app')
@section('title', 'Detail Pemesanan')
@section('page-title', 'Detail Pemesanan')

@section('content')
<div class="page-heading">
    <div>
        <h1>{{ $booking->booking_code }}</h1>
        <p>Detail reservasi kamar, status check-in, dan pembayaran.</p>
    </div>
    <a href="{{ route('bookings.index') }}" class="button button-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="row g-4">
    <div class="col-md-7">
        <div class="card mb-3">
            <div class="card-heading">
                <div>
                    <h2>Informasi Pemesanan</h2>
                    <p>Detail lengkap tamu dan jadwal menginap.</p>
                </div>
                @php $map = ['pending'=>'warning','checked_in'=>'success','checked_out'=>'info','cancelled'=>'danger']; @endphp
                <span class="badge bg-{{ $map[$booking->status] ?? 'secondary' }}">{{ \App\Support\StatusLabel::format($booking->status) }}</span>
            </div>
            <div class="card-body p-4">
                <div class="summary-list">
                    <div class="summary-row"><span>Kode Booking</span><strong>{{ $booking->booking_code }}</strong></div>
                    <div class="summary-row"><span>Tamu</span><strong><a href="{{ route('guests.show', $booking->id_guest) }}" class="text-decoration-none" style="color:var(--teal);">{{ $booking->guest->name }}</a></strong></div>
                    <div class="summary-row"><span>NIK</span><strong>{{ $booking->guest->nik }}</strong></div>
                    <div class="summary-row"><span>Kamar</span><strong>{{ $booking->room->room_number }} · {{ $booking->room->roomType->name }}</strong></div>
                    <div class="summary-row"><span>Check-in</span><strong>{{ $booking->check_in->format('d F Y') }}</strong></div>
                    <div class="summary-row"><span>Check-out</span><strong>{{ $booking->check_out->format('d F Y') }}</strong></div>
                    <div class="summary-row"><span>Jumlah Malam</span><strong>{{ $booking->nights }} malam</strong></div>
                    <div class="summary-row"><span>Jumlah Tamu</span><strong>{{ $booking->number_of_guests }} orang</strong></div>
                    <div class="summary-row"><span>Total Harga</span><strong style="color:var(--navy);font-size:15px;">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong></div>
                    <div class="summary-row"><span>Dibuat oleh</span><strong>{{ $booking->user->name }}</strong></div>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="d-flex gap-2 flex-wrap">
            @if($booking->status === 'pending')
                <button class="button button-primary btn-checkin" data-id="{{ $booking->id_booking }}">
                    <i class="bi bi-box-arrow-in-right"></i> Check-in
                </button>
                <a href="{{ route('bookings.edit', $booking->id_booking) }}" class="button button-secondary">Edit</a>
                <button class="button button-danger btn-cancel" data-id="{{ $booking->id_booking }}">Batalkan</button>
            @endif
            @if($booking->status === 'checked_in')
                <button class="button button-primary btn-checkout" data-id="{{ $booking->id_booking }}">
                    <i class="bi bi-box-arrow-right"></i> Check-out
                </button>
                @if(!$booking->payment)
                    <a href="{{ route('payments.create', ['booking_id' => $booking->id_booking]) }}" class="button button-secondary">
                        <i class="bi bi-credit-card"></i> Input Pembayaran
                    </a>
                @endif
            @endif
        </div>
    </div>

    <div class="col-md-5">
        <div class="card">
            <div class="card-heading">
                <div>
                    <h2>Status Pembayaran</h2>
                    <p>Ringkasan transaksi untuk booking ini.</p>
                </div>
            </div>
            <div class="card-body p-4">
                @if($booking->payment)
                    <div class="summary-list mb-3">
                        <div class="summary-row"><span>Jumlah</span><strong>Rp {{ number_format($booking->payment->amount, 0, ',', '.') }}</strong></div>
                        <div class="summary-row"><span>Metode</span><strong>{{ strtoupper($booking->payment->payment_method) }}</strong></div>
                        <div class="summary-row"><span>Tanggal</span><strong>{{ $booking->payment->payment_date->format('d/m/Y H:i') }}</strong></div>
                        <div class="summary-row">
                            <span>Status</span>
                            @php $pmap = ['pending'=>'warning','paid'=>'success','refunded'=>'info']; @endphp
                            <span class="badge bg-{{ $pmap[$booking->payment->status] ?? 'secondary' }}">{{ $booking->payment->status }}</span>
                        </div>
                    </div>
                    @if($booking->payment->status === 'pending')
                        <button class="button button-primary button-wide btn-verify" data-id="{{ $booking->payment->id_payment }}">
                            <i class="bi bi-check-circle"></i> Verifikasi Pembayaran
                        </button>
                    @endif
                    @if($booking->payment->status === 'paid')
                        <a href="{{ route('payments.receipt', $booking->payment->id_payment) }}" class="button button-primary button-wide">
                            <i class="bi bi-file-earmark-pdf"></i> Unduh Bukti Pembayaran (PDF)
                        </a>
                    @endif
                @else
                    <div class="info-callout mb-3">
                        <i class="bi bi-info-circle"></i>
                        <span>Belum ada pembayaran yang tercatat untuk pemesanan ini.</span>
                    </div>
                    @if($booking->status !== 'cancelled')
                        <a href="{{ route('payments.create', ['booking_id' => $booking->id_booking]) }}" class="button button-primary button-wide">
                            <i class="bi bi-credit-card"></i> Input Pembayaran
                        </a>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function reloadPage() { location.reload(); }
$('.btn-checkin').on('click', function() {
    Swal.fire({title:'Check-in?',icon:'question',showCancelButton:true,confirmButtonText:'Ya'}).then(r=>{
        if(r.isConfirmed) $.ajax({url:'/bookings/'+$(this).data('id')+'/check-in',type:'PATCH',
            success(res){Swal.fire('Berhasil',res.message,'success').then(reloadPage);},
            error(e){Swal.fire('Gagal',e.responseJSON?.message,'error');}});
    });
});
$('.btn-checkout').on('click', function() {
    Swal.fire({title:'Check-out?',icon:'question',showCancelButton:true,confirmButtonText:'Ya'}).then(r=>{
        if(r.isConfirmed) $.ajax({url:'/bookings/'+$(this).data('id')+'/check-out',type:'PATCH',
            success(res){Swal.fire('Berhasil',res.message,'success').then(reloadPage);},
            error(e){Swal.fire('Gagal',e.responseJSON?.message,'error');}});
    });
});
$('.btn-verify').on('click', function() {
    $.ajax({url:'/payments/'+$(this).data('id')+'/verify',type:'PATCH',
        success(res){Swal.fire('Berhasil',res.message,'success').then(reloadPage);},
        error(e){Swal.fire('Gagal',e.responseJSON?.message,'error');}
    });
});
</script>
@endpush
