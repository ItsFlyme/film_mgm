<!DOCTYPE html>
<html lang="id" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f7fa">
    <title>Pengaturan Akun | Teater Film MGM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/queue-theme.css') }}" rel="stylesheet">
</head>

<body class="admin-page">
    <header class="site-header">
        <div class="brand">
            <button type="button" class="brand-mark theme-logo-toggle" aria-label="Aktifkan mode gelap" aria-pressed="false" title="Ganti tema">
                <img class="brand-logo brand-logo-light" src="{{ asset('images/mgm-logo-light.png') }}" alt="">
                <img class="brand-logo brand-logo-dark" src="{{ asset('images/mgm-logo-dark.png') }}" alt="">
            </button>
            <a class="brand-copy" href="{{ route('queue.index') }}" aria-label="Teater Film Dokumenter Museum Gunungapi Merapi">
                <strong>MUSEUM GUNUNGAPI MERAPI</strong>
                <span>Sistem antrean teater film</span>
            </a>
        </div>

        <div class="header-center">
            <nav class="site-nav" aria-label="Navigasi halaman">
                <a href="{{ route('queue.index') }}">Layar TV</a>
                <a href="{{ route('queue.kiosk') }}">Form</a>
                <a href="{{ route('queue.admin') }}" aria-current="page">Admin</a>
            </nav>
            @include('queue.partials.theme-toggle')
            @include('queue.partials.account-menu')
        </div>

        <div class="header-meta">
            <time id="live-date" class="header-date"></time>
            <time id="live-clock" class="header-clock">--:--:-- WIB</time>
        </div>
    </header>

    <div class="admin-layout">
        <aside class="admin-sidebar" aria-label="Navigasi dashboard">
            <div class="sidebar-group">
                <p class="sidebar-label">Navigasi</p>
                <a class="sidebar-link" href="{{ route('queue.admin') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1V10Z"></path></svg>
                    Ringkasan operasional
                </a>
            </div>
            <div class="sidebar-group">
                <p class="sidebar-label">Pengelolaan</p>
                <a class="sidebar-link" href="{{ route('queue.film-titles.index') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"></rect><path d="M7 4v16m10-16v16M3 9h4m-4 6h4m10-6h4m-4 6h4"></path></svg>
                    Judul film dokumenter
                </a>
                <a class="sidebar-link" href="{{ route('queue.ads.manage') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"></rect><circle cx="8.5" cy="9" r="1.5"></circle><path d="m21 15-5-5L5 20"></path></svg>
                    Editor slide promosi TV
                </a>
                <a class="sidebar-link" href="{{ route('queue.history') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"></path><path d="M3 3v5h5m4-1v5l3 2"></path></svg>
                    Riwayat semua waktu
                </a>
                <a class="sidebar-link" href="{{ route('queue.account-settings.edit') }}" aria-current="page">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><circle cx="12" cy="8" r="3.5"></circle><path d="M5 20v-1.5a7 7 0 0 1 14 0V20"></path></svg>
                    Pengaturan akun
                </a>
                @can('manage-accounts')
                    <a class="sidebar-link" href="{{ route('queue.accounts.index') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><circle cx="9" cy="8" r="3.5"></circle><path d="M2.5 20v-1.5a6.5 6.5 0 0 1 13 0V20M17 8h5m-2.5-2.5v5"></path></svg>
                        Manajemen akun
                    </a>
                @endcan
            </div>
            <div class="sidebar-status">
                <strong><span class="admin-online-indicator" aria-hidden="true"></span>Akun aktif</strong>
                Kelola identitas dan keamanan akun.
            </div>
        </aside>

        <main class="admin-content">
            <section class="admin-intro">
                <div>
                    <p class="page-kicker">Dashboard / Akun saya</p>
                    <h1 class="page-title">Pengaturan Akun</h1>
                    <p class="page-description">Perbarui identitas dan password akun yang sedang Anda gunakan.</p>
                </div>
            </section>

            @if($errors->any())
                <div class="alert alert-danger py-2" role="alert">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="panel admin-section account-settings-panel">
                <div class="account-settings-copy">
                    <h2 class="panel-title">Informasi Akun</h2>
                    <p>Nama ditampilkan di dashboard. Gunakan username ini untuk masuk ke sistem teater.</p>
                </div>
                <div class="account-settings-form">
                    @if(session('profile_success'))
                        <div class="alert alert-success py-2" role="status">{{ session('profile_success') }}</div>
                    @endif
                    <form action="{{ route('queue.account-settings.profile') }}" method="POST" class="row g-3">
                        @csrf
                        @method('PATCH')
                        <div class="col-md-6">
                            <label for="profile-name" class="form-label">Nama</label>
                            <input id="profile-name" name="name" type="text" value="{{ old('name', auth()->user()->name) }}" maxlength="255" autocomplete="name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="profile-username" class="form-label">Username</label>
                            <input id="profile-username" name="username" type="text" value="{{ old('username', auth()->user()->username) }}" minlength="3" maxlength="50" autocomplete="username" class="form-control" required>
                        </div>
                        <div class="col-12 account-settings-actions">
                            <button type="submit" class="btn btn-accent">Simpan perubahan</button>
                            <span class="form-text">Perubahan username berlaku pada login berikutnya.</span>
                        </div>
                    </form>
                </div>
            </section>

            <section class="panel admin-section account-settings-panel">
                <div class="account-settings-copy">
                    <h2 class="panel-title">Kode Pemulihan</h2>
                    <p>Simpan kode ini di tempat aman. Kode baru akan menggantikan kode sebelumnya dan hanya ditampilkan sekali.</p>
                </div>
                <div class="account-settings-form">
                    @if(session('recovery_code'))
                        <div class="alert alert-success py-2" role="status">
                            Kode pemulihan Anda:
                            <code class="d-block mt-2 fs-6 user-select-all">{{ session('recovery_code') }}</code>
                            <span class="d-block mt-2">Simpan sekarang. Kode tidak akan ditampilkan lagi setelah meninggalkan halaman.</span>
                        </div>
                    @endif
                    <form action="{{ route('queue.account-settings.recovery-code') }}" method="POST" class="row g-3">
                        @csrf
                        <div class="col-md-6">
                            <label for="recovery-current-password" class="form-label">Konfirmasi password saat ini</label>
                            <input id="recovery-current-password" name="current_password" type="password" autocomplete="current-password" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-outline-secondary">Buat kode pemulihan baru</button>
                        </div>
                    </form>
                </div>
            </section>

            <section class="panel admin-section account-settings-panel">
                <div class="account-settings-copy">
                    <h2 class="panel-title">Ganti Password</h2>
                    <p>Masukkan password saat ini untuk menggantinya dengan password baru.</p>
                </div>
                <div class="account-settings-form">
                    @if(session('password_success'))
                        <div class="alert alert-success py-2" role="status">{{ session('password_success') }}</div>
                    @endif
                    <form action="{{ route('queue.account-settings.password') }}" method="POST" class="row g-3">
                        @csrf
                        @method('PATCH')
                        <div class="col-md-6">
                            <label for="current-password" class="form-label">Password saat ini</label>
                            <input id="current-password" name="current_password" type="password" autocomplete="current-password" class="form-control" required>
                        </div>
                        <div class="col-md-6"></div>
                        <div class="col-md-6">
                            <label for="new-password" class="form-label">Password baru</label>
                            <input id="new-password" name="password" type="password" minlength="8" autocomplete="new-password" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="new-password-confirmation" class="form-label">Konfirmasi password baru</label>
                            <input id="new-password-confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <p class="form-text mb-0">Gunakan minimal 8 karakter. Hindari nama atau username Anda.</p>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-accent">Ubah password</button>
                        </div>
                    </form>
                </div>
            </section>

            <p class="account-security-note">Jaga kerahasiaan akun Anda. Jangan bagikan username dan password kepada orang lain.</p>
        </main>
    </div>

    <script>
        const liveDate = document.getElementById('live-date');
        const liveClock = document.getElementById('live-clock');
        const dateFormatter = new Intl.DateTimeFormat('id-ID', {
            timeZone: 'Asia/Jakarta',
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
        const clockFormatter = new Intl.DateTimeFormat('id-ID', {
            timeZone: 'Asia/Jakarta',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        });
        const updateClock = () => {
            const now = new Date();
            liveDate.textContent = dateFormatter.format(now);
            liveClock.textContent = `${clockFormatter.format(now)} WIB`;
        };
        updateClock();
        setInterval(updateClock, 1000);
    </script>
</body>

</html>
