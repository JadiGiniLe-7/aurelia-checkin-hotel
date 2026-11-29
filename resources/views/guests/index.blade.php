@extends('layouts.app')
@section('title', 'Data Tamu')
@section('page-title', 'Manajemen Tamu')

@section('content')
<div class="page-heading">
    <div>
        <h1>Data Tamu</h1>
        <p>Kelola profil dan informasi tamu hotel.</p>
    </div>
    <a href="{{ route('guests.create') }}" class="button button-primary">
        <i class="bi bi-plus-lg"></i> Tambah Tamu
    </a>
</div>

<div class="card">
    <div class="card-body p-4">
        <div class="table-wrap">
            <table id="guests-table" class="table table-hover w-100">
                <thead>
                    <tr><th>NIK</th><th>Nama</th><th>Telepon</th><th>Email</th><th>Aksi</th></tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$('#guests-table').DataTable({
    processing: true, serverSide: true,
    ajax: '{{ route('guests.index') }}',
    columns: [
        { data: 'nik' }, { data: 'name' }, { data: 'phone' }, { data: 'email' },
        { data: 'action', orderable: false }
    ],
    language: { url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/id.json' }
});
$(document).on('click', '.btn-delete', function () {
    const id = $(this).data('id');
    Swal.fire({title:'Hapus tamu?',icon:'warning',showCancelButton:true,confirmButtonColor:'#d33',confirmButtonText:'Hapus'})
    .then(r => { if(r.isConfirmed) $.ajax({url:'/guests/'+id,type:'DELETE',
        success(res){Swal.fire('Berhasil',res.message,'success').then(()=>$('#guests-table').DataTable().ajax.reload());},
        error(e){Swal.fire('Gagal',e.responseJSON?.message,'error');}
    }); });
});
</script>
@endpush
