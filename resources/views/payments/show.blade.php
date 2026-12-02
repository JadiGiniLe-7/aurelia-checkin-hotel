@extends('layouts.app')
@section('title', 'Detail Pembayaran')
@section('page-title', 'Detail Pembayaran')

@section('content')
<div class="page-heading">
    <div>
        <h1>Detail Pembayaran</h1>
        <p>Rincian transaksi pembayaran untuk booking {{ $payment->booking->booking_code }}.</p>
    </div>
    <a href="{{ route('payments.index') }}" class="button button-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width:600px">
    <div class="card-heading">
        <div>
            <h2>Informasi Pembayaran</h2>
            <p>Bukti pencatatan transaksi sistem.</p>
        </div>
        @php $pmap = ['pending'=>'warning','paid'=>'success','refunded'=>'info']; @endphp
        <span class="badge bg-{{ $pmap[$payment->status] ?? 'secondary' }}">{{ \App\Support\StatusLabel::format($payment->status) }}</span>
    </div>
    <div class="card-body p-4">
        <div class="summary-list">
            <div class="summary-row"><span>Kode Booking</span><strong><a href="{{ route('bookings.show', $payment->id_booking) }}" class="text-decoration-none" style="color:var(--teal);">{{ $payment->booking->booking_code }}</a></strong></div>
            <div class="summary-row"><span>Tamu</span><strong>{{ $payment->booking->guest->name }}</strong></div>
            <div class="summary-row"><span>Kamar</span><strong>{{ $payment->booking->room->room_number }} ({{ $payment->booking->room->roomType->name }})</strong></div>
            <div class="summary-row"><span>Jumlah Dibayar</span><strong style="color:var(--navy);font-size:15px;">Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong></div>
            <div class="summary-row"><span>Metode Pembayaran</span><strong>{{ strtoupper($payment->payment_method) }}</strong></div>
            <div class="summary-row"><span>Tanggal Pembayaran</span><strong>{{ $payment->payment_date->format('d F Y H:i') }}</strong></div>
            <div class="summary-row"><span>Dicatat oleh</span><strong>{{ $payment->user->name }}</strong></div>
        </div>

        @if($payment->status === 'pending' || $payment->status === 'paid')
        <div class="d-flex gap-2 mt-4 pt-3 border-top flex-wrap">
            @if($payment->status === 'pending')
                <button class="button button-primary btn-verify" data-id="{{ $payment->id_payment }}">
                    <i class="bi bi-check-circle"></i> Verifikasi Pembayaran
                </button>
            @endif
            @if($payment->status === 'paid')
                <a href="{{ route('payments.receipt', $payment->id_payment) }}" class="button button-primary">
                    <i class="bi bi-file-earmark-pdf"></i> Unduh Bukti Pembayaran (PDF)
                </a>
            @endif
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
$('.btn-verify').on('click', function () {
    const id = $(this).data('id');
    Swal.fire({title:'Verifikasi pembayaran?',icon:'question',showCancelButton:true,confirmButtonText:'Ya'})
    .then(r => { if(r.isConfirmed) $.ajax({url:'/payments/'+id+'/verify',type:'PATCH',
        success(res){Swal.fire('Berhasil',res.message,'success').then(()=>location.reload());},
        error(e){Swal.fire('Gagal',e.responseJSON?.message,'error');}
    }); });
});
</script>
@endpush
