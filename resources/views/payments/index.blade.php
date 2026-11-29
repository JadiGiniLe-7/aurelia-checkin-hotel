@extends('layouts.app')
@section('title', 'Pembayaran')
@section('page-title', 'Manajemen Pembayaran')

@section('content')
<div class="page-heading">
    <div>
        <h1>Pembayaran</h1>
        <p>Pembayaran dicatat melalui detail pemesanan. Buka menu Pemesanan, lalu klik Detail pada pemesanan yang ingin dibayar.</p>
    </div>
</div>

<div class="card">
    <div class="card-body p-4">
        <div class="table-wrap">
            <table id="payments-table" class="table table-hover w-100">
                <thead>
                    <tr><th>Kode Booking</th><th>Tamu</th><th>Jumlah</th><th>Metode</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$('#payments-table').DataTable({
    processing: true, serverSide: true,
    ajax: '{{ route('payments.index') }}',
    columns: [
        { data: 'booking_code' }, { data: 'guest_name' }, { data: 'amount_fmt' },
        { data: 'payment_method' }, { data: 'date_fmt' },
        { data: 'status_badge', orderable: false }, { data: 'action', orderable: false }
    ],
    language: { url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/id.json' }
});

$(document).on('click', '.btn-verify', function () {
    const id = $(this).data('id');
    Swal.fire({title:'Verifikasi pembayaran?',icon:'question',showCancelButton:true,confirmButtonText:'Ya'})
    .then(r => { if(r.isConfirmed) $.ajax({url:'/payments/'+id+'/verify',type:'PATCH',
        success(res){Swal.fire('Berhasil',res.message,'success').then(()=>$('#payments-table').DataTable().ajax.reload());},
        error(e){Swal.fire('Gagal',e.responseJSON?.message,'error');}
    }); });
});
</script>
@endpush
