@extends('layouts.app')
@section('title', 'Manajemen User')
@section('page-title', 'Manajemen User')

@section('content')
<div class="page-heading">
    <div>
        <h1>Manajemen User</h1>
        <p>Kelola akun staf hotel dan hak aksesnya.</p>
    </div>
    <a href="{{ route('users.create') }}" class="button button-primary">
        <i class="bi bi-plus-lg"></i> Tambah User
    </a>
</div>

<div class="card">
    <div class="card-body p-4">
        <div class="table-wrap">
            <table id="users-table" class="table table-hover w-100">
                <thead>
                    <tr><th>Nama</th><th>Email</th><th>Role</th><th>Dibuat</th><th>Aksi</th></tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$('#users-table').DataTable({
    processing: true, serverSide: true,
    ajax: '{{ route('users.index') }}',
    columns: [
        { data: 'name' }, { data: 'email' }, { data: 'role' },
        { data: 'created_at' }, { data: 'action', orderable: false }
    ],
    language: { url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/id.json' }
});
$(document).on('click', '.btn-delete', function () {
    const id = $(this).data('id');
    Swal.fire({title:'Hapus user?',icon:'warning',showCancelButton:true,confirmButtonColor:'#d33',confirmButtonText:'Hapus'})
    .then(r => { if(r.isConfirmed) $.ajax({url:'/users/'+id,type:'DELETE',
        success(res){Swal.fire('Berhasil',res.message,'success').then(()=>$('#users-table').DataTable().ajax.reload());},
        error(e){Swal.fire('Gagal',e.responseJSON?.message,'error');}
    }); });
});
</script>
@endpush
