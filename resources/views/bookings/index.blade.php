@extends('layouts.app')
@section('title', 'Pemesanan')
@section('page-title', 'Manajemen Pemesanan')

@section('content')
<div class="page-heading">
    <div>
        <h1>Pemesanan</h1>
        <p>Kelola reservasi, check-in, dan status menginap tamu.</p>
    </div>
    <a href="{{ route('bookings.create') }}" class="button button-primary">
        <i class="bi bi-plus-lg"></i> Buat Pemesanan
    </a>
</div>

<div class="card">
    <div class="card-body p-4">
        <div class="table-wrap">
            <table id="bookings-table" class="table table-hover w-100">
                <thead>
                    <tr>
                        <th>Kode</th><th>Tamu</th><th>Kamar</th>
                        <th>Check-in</th><th>Check-out</th>
                        <th>Total</th><th>Status</th><th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$('#bookings-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: '{{ route('bookings.index') }}',
    columns: [
        { data: 'booking_code' },
        { data: 'guest_name' },
        { data: 'room_number' },
        { data: 'check_in_fmt' },
        { data: 'check_out_fmt' },
        { data: 'total_fmt' },
        { data: 'status_badge', orderable: false },
        { data: 'action', orderable: false }
    ],
    language: { url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/id.json' }
});

$(document).on('click', '.btn-checkin', function () {
    const id = $(this).data('id');
    Swal.fire({ title: 'Konfirmasi Check-in?', icon: 'question', showCancelButton: true, confirmButtonText: 'Ya' })
    .then(r => { if (r.isConfirmed) $.ajax({ url: '/bookings/' + id + '/check-in', type: 'PATCH',
        success(res) { Swal.fire('Berhasil', res.message, 'success').then(() => $('#bookings-table').DataTable().ajax.reload()); },
        error(err) { Swal.fire('Gagal', err.responseJSON?.message, 'error'); }
    }); });
});

$(document).on('click', '.btn-checkout', function () {
    const id = $(this).data('id');
    Swal.fire({ title: 'Konfirmasi Check-out?', icon: 'question', showCancelButton: true, confirmButtonText: 'Ya' })
    .then(r => { if (r.isConfirmed) $.ajax({ url: '/bookings/' + id + '/check-out', type: 'PATCH',
        success(res) { Swal.fire('Berhasil', res.message, 'success').then(() => $('#bookings-table').DataTable().ajax.reload()); },
        error(err) { Swal.fire('Gagal', err.responseJSON?.message, 'error'); }
    }); });
});
</script>
@endpush
