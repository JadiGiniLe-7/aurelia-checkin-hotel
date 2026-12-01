<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#102A43">
    <title>Login — Aurelia Hotel Operations</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('logo.jpeg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/aurelia.css') }}">
    <script>
        document.documentElement.classList.add('anim-pending');
        if (localStorage.getItem('aurelia_theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
</head>
<body>
    <main class="login-shell">
        <section class="login-panel">
            <div class="brand">
                <div class="brand-mark brand-mark-logo"><img src="{{ asset('logo.jpeg') }}" alt="Logo Aurelia"></div>
                <div>
                    <p class="brand-name">Aurelia</p>
                    <p class="brand-sub">Hotel Operations</p>
                </div>
            </div>

            <div class="login-form-wrap">
                <p class="eyebrow">Area Staf</p>
                <h1 class="login-title">Sistem Check-In<br>Tamu Hotel</h1>
                <p class="login-copy">Masuk untuk mengelola operasional dan pengalaman menginap setiap tamu.</p>

                <form class="form-stack" method="POST" action="{{ route('login') }}">
                    @csrf

                    @if($errors->any())
                        <div class="login-error">
                            <i class="bi bi-exclamation-circle"></i>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    <div class="field">
                        <label for="login-email">Email</label>
                        <input id="login-email" type="email" name="email" value="{{ old('email') }}" placeholder="contoh: admin@hotel.com" autocomplete="username" required autofocus>
                    </div>

                    <div class="field">
                        <label for="login-password">Password</label>
                        <input id="login-password" type="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required>
                    </div>

                    <label style="display:flex;align-items:center;gap:8px;font-size:13px;color:#536577;cursor:pointer;">
                        <input type="checkbox" name="remember" id="remember" style="width:16px;height:16px;accent-color:var(--teal);">
                        <span>Ingat saya</span>
                    </label>

                    <button class="button button-primary button-wide" type="submit">
                        Login <i class="bi bi-arrow-up-right"></i>
                    </button>
                </form>
            </div>

            <div class="login-foot">
                <i class="bi bi-shield-check"></i>
                <span>Akses terbatas untuk staf hotel yang berwenang.</span>
            </div>
        </section>

        <aside class="login-visual">
            <img src="{{ asset('ellemariekyllo_pindown.io_1795678605.jpg') }}" alt="Visual login" class="visual-image">
            <div class="visual-content">
                <p class="eyebrow" style="color: #d8b574;">Aurelia Hotel</p>
                <h2>Every stay begins with a seamless welcome.</h2>
                <p>Ruang kerja yang terfokus untuk menciptakan pengalaman kedatangan yang hangat, cepat, dan rapi.</p>
                <div class="visual-meta">
                    <span class="visual-line"></span>
                    <span>Hotel Operations · Indonesia</span>
                </div>
            </div>
        </aside>
    </main>
    <script>
        (function () {
            function revealPage() {
                document.documentElement.classList.remove('anim-pending');
                document.body.classList.add('page-loaded');
            }
            window.addEventListener('load', revealPage);
            setTimeout(revealPage, 800);
        })();
    </script>
</body>
</html>
