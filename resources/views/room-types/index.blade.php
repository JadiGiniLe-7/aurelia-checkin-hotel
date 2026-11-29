@extends('layouts.app')
@section('title', 'Tipe Kamar')
@section('page-title', 'Manajemen Tipe Kamar')

@section('content')
<div class="page-heading">
    <div>
        <h1>Tipe Kamar</h1>
        <p>Kelola kategori kamar, kapasitas tamu, dan tarif per malam.</p>
    </div>
    <a href="{{ route('room-types.create') }}" class="button button-primary">
        <i class="bi bi-plus-lg"></i> Tambah Tipe Kamar
    </a>
</div>

<div class="card">
    <div class="card-body p-4">
        <div class="table-wrap">
            <table id="room-types-table" class="table table-hover w-100">
                <thead>
                    <tr><th>Nama Tipe</th><th>Kapasitas</th><th>Harga/Malam</th><th>Jumlah Kamar</th><th>Aksi</th></tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$('#room-types-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: '{{ route('room-types.index') }}',
    columns: [
        { data: 'name' },
        { data: 'capacity' },
        { data: 'price_fmt' },
        { data: 'rooms_count', orderable: false, searchable: false },
        { data: 'action', orderable: false, searchable: false }
    ],
    language: { url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/id.json' }
});

$(document).on('click', '.btn-delete', function () {
    const id = $(this).data('id');
    Swal.fire({title:'Hapus tipe kamar?',text:'Pastikan tidak ada kamar terdaftar.',icon:'warning',showCancelButton:true,confirmButtonColor:'#d33',confirmButtonText:'Hapus'})
    .then(r => {
        if(r.isConfirmed) $.ajax({url:'/room-types/'+id,type:'DELETE',
            success(res){Swal.fire('Berhasil',res.message,'success').then(()=>$('#room-types-table').DataTable().ajax.reload());},
            error(e){Swal.fire('Gagal',e.responseJSON?.message,'error');}
        });
    });
});
</script>
@endpush
