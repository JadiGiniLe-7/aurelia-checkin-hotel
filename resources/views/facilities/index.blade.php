@extends('layouts.app')
@section('title', 'Fasilitas Kamar')
@section('page-title', 'Manajemen Fasilitas')

@section('content')
<div class="page-heading">
    <div>
        <h1>Master Fasilitas</h1>
        <p>Kelola daftar fasilitas yang dapat dipasang pada setiap kamar hotel.</p>
    </div>
    <a href="{{ route('facilities.create') }}" class="button button-primary">
        <i class="bi bi-plus-lg"></i> Tambah Fasilitas
    </a>
</div>

<div class="card">
    <div class="card-body p-4">
        <div class="table-wrap">
            <table id="facilities-table" class="table table-hover w-100">
                <thead>
                    <tr><th>Nama Fasilitas</th><th>Ikon</th><th>Digunakan</th><th>Aksi</th></tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$('#facilities-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: '{{ route('facilities.index') }}',
    columns: [
        { data: 'name' },
        { data: 'icon_preview', orderable: false, searchable: false },
        { data: 'rooms_count', orderable: false, searchable: false },
        { data: 'action', orderable: false, searchable: false }
    ],
    language: { url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/id.json' }
});

$(document).on('click', '.btn-delete', function () {
    const id = $(this).data('id');
    Swal.fire({title:'Hapus fasilitas?',text:'Fasilitas akan dilepas dari seluruh kamar.',icon:'warning',showCancelButton:true,confirmButtonColor:'#b6484b',confirmButtonText:'Hapus',cancelButtonText:'Batal'})
    .then(r => {
        if(r.isConfirmed) $.ajax({url:'/facilities/'+id,type:'DELETE',
            success(res){Swal.fire('Berhasil',res.message,'success').then(()=>$('#facilities-table').DataTable().ajax.reload());},
            error(e){Swal.fire('Gagal',e.responseJSON?.message,'error');}
        });
    });
});
</script>
@endpush
