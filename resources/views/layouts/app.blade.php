<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#102A43">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Hotel Check-in Dashboard') — Aurelia</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('logo.jpeg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <!-- Aurelia UI -->
    <link rel="stylesheet" href="{{ asset('css/aurelia.css') }}">
    <script>
        document.documentElement.classList.add('anim-pending');
        if (localStorage.getItem('aurelia_sidebar_hidden') === '1') {
            document.documentElement.classList.add('sidebar-hidden-init');
        }
        if (localStorage.getItem('aurelia_theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
    <!-- CDN ChartJS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.6.2/chart.umd.min.js"></script>

    @stack('styles')
</head>
<body>
<script>
    if (document.documentElement.classList.contains('sidebar-hidden-init')) {
        document.body.classList.add('sidebar-hidden');
        document.documentElement.classList.remove('sidebar-hidden-init');
    }
</script>
@php
    $user = auth()->user();
    $nameParts = preg_split('/\s+/', trim($user->name));
    $initials = strtoupper(substr($nameParts[0] ?? 'U', 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));
    $roleName = $user->getRoleNames()->first() ?? 'staff';
@endphp

<div class="app-shell">
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>
    <div class="sidebar-hover-zone" id="sidebarHoverZone"></div>

    <!-- Sidebar -->
    <aside class="sidebar" id="appSidebar">
        <div class="brand">
            <div class="brand-mark brand-mark-logo"><img src="{{ asset('logo.jpeg') }}" alt="Logo Aurelia"></div>
            <div>
                <p class="brand-name">Aurelia</p>
                <p class="brand-sub">Hotel Operations</p>
            </div>
        </div>

        <p class="nav-label">Menu</p>
        <nav class="nav-list">
            <a href="{{ route('dashboard') }}" class="nav-item @active('dashboard')">
                <i class="bi bi-speedometer2"></i><span>Dashboard</span>
            </a>
        </nav>

        <p class="nav-label">Operasional</p>
        <nav class="nav-list">
            <a href="{{ route('bookings.index') }}" class="nav-item @active('bookings*')">
                <i class="bi bi-calendar-check"></i><span>Pemesanan</span>
            </a>
            <a href="{{ route('payments.index') }}" class="nav-item @active('payments*')">
                <i class="bi bi-credit-card"></i><span>Pembayaran</span>
            </a>
            <a href="{{ route('guests.index') }}" class="nav-item @active('guests*')">
                <i class="bi bi-people"></i><span>Data Tamu</span>
            </a>
        </nav>

        <p class="nav-label">Master</p>
        <nav class="nav-list">
            <a href="{{ route('rooms.index') }}" class="nav-item @active('rooms*')">
                <i class="bi bi-door-open"></i><span>Kamar</span>
            </a>
            @role('admin')
            <a href="{{ route('room-types.index') }}" class="nav-item @active('room-types*')">
                <i class="bi bi-tags"></i><span>Tipe Kamar</span>
            </a>
            <a href="{{ route('facilities.index') }}" class="nav-item @active('facilities*')">
                <i class="bi bi-stars"></i><span>Fasilitas</span>
            </a>
            @endrole
        </nav>

        @role('admin')
        <p class="nav-label">Admin</p>
        <nav class="nav-list">
            <a href="{{ route('users.index') }}" class="nav-item @active('users*')">
                <i class="bi bi-person-gear"></i><span>Manajemen User</span>
            </a>
        </nav>
        @endrole

        <div class="nav-spacer"></div>

        <a href="{{ route('profile.show') }}" class="sidebar-user text-decoration-none {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <span class="avatar">{{ $initials }}</span>
            <span class="user-copy">
                <strong>{{ $user->name }}</strong>
                <span>{{ $roleName }}</span>
            </span>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-item logout-item">
                <i class="bi bi-box-arrow-right"></i><span>Keluar</span>
            </button>
        </form>
    </aside>

    <!-- Main Zone -->
    <div class="main-zone">
        <div class="mobile-head">
            <div class="brand">
                <div class="brand-mark brand-mark-logo"><img src="{{ asset('logo.jpeg') }}" alt="Logo Aurelia"></div>
                <div>
                    <p class="brand-name">Aurelia</p>
                    <p class="brand-sub">Hotel Operations</p>
                </div>
            </div>
            <button type="button" class="button button-secondary" id="mobileMenuBtn" aria-label="Menu" style="min-height:36px;padding:0 10px;">
                <i class="bi bi-list fs-5"></i>
            </button>
        </div>

        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="icon-button" id="sidebarToggleBtn" aria-label="Toggle Sidebar" title="Sembunyikan / Tampilkan Sidebar">
                    <i class="bi bi-layout-sidebar-inset"></i>
                </button>
                <div class="topbar-context">
                    <strong>Hotel Aurelia</strong> &nbsp;/&nbsp; @yield('page-title', 'Dashboard')
                </div>
            </div>
            <div class="topbar-actions">
                <span class="role-chip">{{ $roleName }}</span>
                <a href="{{ route('profile.show') }}" class="profile-mini text-decoration-none">
                    <span class="avatar">{{ $initials }}</span>
                    <span>{{ $user->name }}</span>
                    <i class="bi bi-chevron-down" style="font-size:12px;"></i>
                </a>
                <button type="button" class="icon-button" id="themeToggleBtn" aria-label="Toggle Mode Gelap" title="Mode Gelap / Terang">
                    <i class="bi bi-moon-stars"></i>
                </button>
            </div>
        </header>

        <main class="content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius:10px;">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger border-0 shadow-sm mb-4" style="border-radius:10px;">
                    <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Float-in animation when page finishes loading
    (function () {
        function revealPage() {
            document.documentElement.classList.remove('anim-pending');
            document.body.classList.add('page-loaded');
        }
        window.addEventListener('load', revealPage);
        setTimeout(revealPage, 800);
    })();

    // Dark mode toggle
    (function () {
        const themeBtn = document.getElementById('themeToggleBtn');

        function updateThemeIcon() {
            const icon = themeBtn?.querySelector('i');
            if (!icon) return;
            const isDark = document.documentElement.classList.contains('dark');
            icon.className = isDark ? 'bi bi-sun' : 'bi bi-moon-stars';
        }
        updateThemeIcon();

        themeBtn?.addEventListener('click', function () {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('aurelia_theme', isDark ? 'dark' : 'light');
            updateThemeIcon();
        });
    })();

    // Desktop sidebar toggle & left-edge hover reveal
    (function () {
        const toggleBtn = document.getElementById('sidebarToggleBtn');
        const sidebar = document.getElementById('appSidebar');
        const hoverZone = document.getElementById('sidebarHoverZone');
        let hideTimer = null;

        function updateToggleIcon() {
            const icon = toggleBtn?.querySelector('i');
            if (!icon) return;
            const hidden = document.body.classList.contains('sidebar-hidden');
            icon.className = hidden ? 'bi bi-layout-sidebar' : 'bi bi-layout-sidebar-inset';
        }
        updateToggleIcon();

        toggleBtn?.addEventListener('click', function () {
            const isHidden = document.body.classList.toggle('sidebar-hidden');
            document.body.classList.remove('sidebar-peek');
            localStorage.setItem('aurelia_sidebar_hidden', isHidden ? '1' : '0');
            updateToggleIcon();
        });

        function showPeek() {
            if (!document.body.classList.contains('sidebar-hidden')) return;
            clearTimeout(hideTimer);
            document.body.classList.add('sidebar-peek');
        }

        function scheduleHidePeek() {
            if (!document.body.classList.contains('sidebar-hidden')) return;
            clearTimeout(hideTimer);
            hideTimer = setTimeout(() => {
                document.body.classList.remove('sidebar-peek');
            }, 140);
        }

        hoverZone?.addEventListener('mouseenter', showPeek);
        document.addEventListener('mousemove', function (e) {
            if (window.innerWidth > 850 && document.body.classList.contains('sidebar-hidden') && e.clientX <= 8) {
                showPeek();
            }
        });
        sidebar?.addEventListener('mouseenter', showPeek);
        sidebar?.addEventListener('mouseleave', scheduleHidePeek);
    })();

    // Mobile sidebar toggle
    document.getElementById('mobileMenuBtn')?.addEventListener('click', function () {
        document.getElementById('appSidebar')?.classList.toggle('open');
        document.getElementById('sidebarBackdrop')?.classList.toggle('open');
    });
    document.getElementById('sidebarBackdrop')?.addEventListener('click', function () {
        document.getElementById('appSidebar')?.classList.remove('open');
        this.classList.remove('open');
    });

    // CSRF for AJAX
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    // Generic delete with SweetAlert
    $(document).on('click', '.btn-delete', function () {
        const id = $(this).data('id');
        const url = $(this).data('url') || window.location.pathname + '/' + id;
        Swal.fire({
            title: 'Hapus data?',
            text: 'Tindakan ini tidak dapat dibatalkan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#b6484b',
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({ url, type: 'DELETE', success(res) {
                    Swal.fire('Berhasil', res.message, 'success').then(() => location.reload());
                }, error(err) {
                    Swal.fire('Gagal', err.responseJSON?.message || 'Terjadi kesalahan.', 'error');
                }});
            }
        });
    });
</script>
@stack('scripts')
</body>
</html>
