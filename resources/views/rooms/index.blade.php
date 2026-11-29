@extends('layouts.app')
@section('title', 'Kamar')
@section('page-title', 'Manajemen Kamar')

@section('content')
<div class="page-heading">
    <div>
        <h1>Data Kamar</h1>
        <p>Pantau ketersediaan dan pengaturan kamar hotel.</p>
    </div>
    @can('rooms.create')
    <a href="{{ route('rooms.create') }}" class="button button-primary">
        <i class="bi bi-plus-lg"></i> Tambah Kamar
    </a>
    @endcan
</div>

<div class="card">
    <div class="card-body p-4">
        <div class="table-wrap">
            <table id="rooms-table" class="table table-hover w-100">
                <thead>
                    <tr><th>No. Kamar</th><th>Tipe</th><th>Harga/Malam</th><th>Status</th><th>Aksi</th></tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$('#rooms-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: '{{ route('rooms.index') }}',
    columns: [
        { data: 'room_number' },
        { data: 'type_name' },
        { data: 'price' },
        { data: 'status_badge', orderable: false },
        { data: 'action', orderable: false }
    ],
    language: { url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/id.json' }
});

$(document).on('click', '.btn-delete', function () {
    const id = $(this).data('id');
    Swal.fire({title:'Hapus kamar?',text:'Pastikan tidak ada booking aktif.',icon:'warning',showCancelButton:true,confirmButtonColor:'#d33',confirmButtonText:'Hapus'})
    .then(r => {
        if(r.isConfirmed) $.ajax({url:'/rooms/'+id,type:'DELETE',
            success(res){Swal.fire('Berhasil',res.message,'success').then(()=>$('#rooms-table').DataTable().ajax.reload());},
            error(e){Swal.fire('Gagal',e.responseJSON?.message,'error');}
        });
    });
});
</script>
@endpush
