@extends('layouts.app')
@section('title', 'Akun Saya')
@section('page-title', 'Akun Saya')

@section('content')
@php
    $user = auth()->user();
    $nameParts = preg_split('/\s+/', trim($user->name));
    $initials = strtoupper(substr($nameParts[0] ?? 'U', 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));
    $roles = $user->getRoleNames();
    $roleName = $roles->first() ?? 'staff';
@endphp

<div class="page-heading">
    <div>
        <h1>Akun Saya</h1>
        <p>Kelola detail akun {{ strtolower($roleName) }}.</p>
    </div>
</div>

<div class="profile-layout">
    {{-- Left Card: Avatar, Name, Email, Role, Actions --}}
    <article class="card profile-card">
        <div class="profile-avatar">{{ $initials }}</div>
        <h2>{{ $user->name }}</h2>
        <p>{{ $user->email }}</p>
        <span class="role-pill">{{ ucfirst($roleName) }}</span>

        <button type="button" class="button button-primary button-wide" style="margin-top: 23px;" data-bs-toggle="modal" data-bs-target="#editProfileModal">
            <i class="bi bi-pencil-square"></i> Edit Profile
        </button>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="button button-secondary button-wide" style="margin-top: 10px;">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </article>

    {{-- Right Column: Details & Access --}}
    <div class="stack">
        <article class="card profile-details">
            <div class="detail-row">
                <span class="detail-icon"><i class="bi bi-person"></i></span>
                <span>
                    <span>Nama Lengkap</span>
                    <strong>{{ $user->name }}</strong>
                </span>
            </div>
            <div class="detail-row">
                <span class="detail-icon"><i class="bi bi-envelope"></i></span>
                <span>
                    <span>Email</span>
                    <strong>{{ $user->email }}</strong>
                </span>
            </div>
            <div class="detail-row">
                <span class="detail-icon"><i class="bi bi-shield-check"></i></span>
                <span>
                    <span>Role Aktif</span>
                    <strong>{{ ucfirst($roleName) }}</strong>
                </span>
            </div>
            <div class="detail-row">
                <span class="detail-icon"><i class="bi bi-building"></i></span>
                <span>
                    <span>Unit Kerja</span>
                    <strong>Front Office · Hotel Aurelia</strong>
                </span>
            </div>
        </article>

        <article class="card card-pad">
            <div class="card-heading" style="padding: 0 0 15px;">
                <div>
                    <h2>Hak Akses &amp; Role</h2>
                    <p>Role dapat diatur oleh Administrator tanpa mengubah data pengguna.</p>
                </div>
                @role('admin')
                    <a href="{{ route('users.index') }}" class="text-link">Kelola role</a>
                @else
                    <button type="button" class="text-link border-0" onclick="Swal.fire('Info', 'Pengaturan role hanya untuk Admin.', 'info')">Kelola role</button>
                @endrole
            </div>

            <div class="access-list">
                @forelse($roles as $r)
                <div>
                    <span class="role-pill">{{ ucfirst($r) }}</span>
                    <small>
                        @if(strtolower($r) === 'admin')
                            Akses penuh manajemen user, kamar, tipe kamar, tamu, booking, dan pembayaran
                        @else
                            Check-in, check-out, data tamu, pemesanan, dan pencatatan pembayaran
                        @endif
                    </small>
                </div>
                @empty
                <div>
                    <span class="role-pill muted">Staff</span>
                    <small>Akses operasional standar hotel</small>
                </div>
                @endforelse
            </div>
        </article>
    </div>
</div>

{{-- Edit Profile Modal --}}
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            <div class="modal-header border-bottom-0 pb-1">
                <div>
                    <h5 class="modal-title" id="editProfileModalLabel" style="font-family:'Playfair Display',Georgia,serif;color:var(--navy);font-weight:600;">Edit Profile</h5>
                    <p class="text-muted small mb-0">Perbarui informasi akun Anda di bawah ini.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')
                <div class="modal-body pt-3">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password Baru <span class="text-muted fw-normal">(opsional)</span></label>
                        <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengganti">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="button button-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="button button-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
