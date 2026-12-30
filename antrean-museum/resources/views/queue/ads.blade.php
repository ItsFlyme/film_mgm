<!DOCTYPE html>
<html lang="id" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f7fa">
    <title>Editor Slide Promosi TV | Teater Film MGM</title>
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
                <a class="sidebar-link" href="{{ route('queue.ads.manage') }}" aria-current="page">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"></rect><circle cx="8.5" cy="9" r="1.5"></circle><path d="m21 15-5-5L5 20"></path></svg>
                    Editor slide promosi TV
                </a>
                <a class="sidebar-link" href="{{ route('queue.history') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"></path><path d="M3 3v5h5m4-1v5l3 2"></path></svg>
                    Riwayat semua waktu
                </a>
                <a class="sidebar-link" href="{{ route('queue.account-settings.edit') }}">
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
                <strong><span class="admin-online-indicator" aria-hidden="true"></span>Sistem aktif</strong>
                Kelola slide promosi di layar teater.
            </div>
        </aside>

        <main class="admin-content">
            <section class="admin-intro">
                <div>
                    <p class="page-kicker">Pengaturan sistem</p>
                    <h1 class="page-title">Editor slide promosi TV</h1>
                    <p class="page-description">Atur gambar, urutan, durasi, dan status tayang promosi di layar teater.</p>
                </div>
            </section>

            @if(session('success'))
                <div class="alert alert-success py-2" role="status">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger py-2" role="alert">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section id="carousel-management" class="panel admin-section">
                <div class="admin-section-head">
                    <div>
                        <h2 class="panel-title">Kelola carousel promosi</h2>
                        <p>Gambar akan otomatis disesuaikan dan diposisikan di tengah tanpa terpotong. Gambar potret akan memenuhi tinggi bingkai, sedangkan gambar lanskap akan dipusatkan. Untuk layar TV 16:9, gunakan gambar lanskap 1920 x 1080 px (atau 1280 x 720 px). Rasio lain tetap utuh dan dapat menyisakan ruang kosong. Format JPG, PNG, atau WebP; ukuran maksimal 2 MB.</p>
                    </div>
                </div>

                <form action="{{ route('queue.ads.store') }}" method="POST" enctype="multipart/form-data" class="ad-form row g-3 mb-3">
                    @csrf
                    <div class="col-md-6">
                        <label for="ad-title" class="form-label">Judul iklan</label>
                        <input id="ad-title" name="title" type="text" maxlength="120" class="form-control" value="{{ old('title') }}" placeholder="Contoh: Jadwal pameran museum" required>
                    </div>
                    <div class="col-md-6">
                        <label for="ad-image" class="form-label">Gambar iklan</label>
                        <input id="ad-image" name="image" type="file" accept=".jpg,.jpeg,.jpe,.jfif,.png,.webp,image/jpeg,image/png,image/webp" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label for="ad-description" class="form-label">Keterangan (opsional)</label>
                        <textarea id="ad-description" name="description" rows="2" maxlength="500" class="form-control" placeholder="Tulis keterangan singkat untuk mendampingi gambar promosi...">{{ old('description') }}</textarea>
                    </div>
                    <div class="col-sm-4 col-md-3">
                        <label for="ad-duration" class="form-label">Durasi tampil (detik)</label>
                        <input id="ad-duration" name="duration_seconds" type="number" min="3" max="60" class="form-control" value="{{ old('duration_seconds', 8) }}" required>
                    </div>
                    <div class="col-sm-4 col-md-3">
                        <label for="ad-order" class="form-label">Urutan tampil</label>
                        <input id="ad-order" name="sort_order" type="number" min="0" max="10000" class="form-control" value="{{ old('sort_order') }}" placeholder="Otomatis jika kosong">
                    </div>
                    <div class="col-sm-4 col-md-3 d-flex align-items-end">
                        <div class="form-check mb-2">
                            <input id="ad-active" name="is_active" type="checkbox" value="1" class="form-check-input" @checked(old('is_active', '1'))>
                            <label for="ad-active" class="form-check-label">Langsung aktifkan</label>
                        </div>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-accent fw-bold admin-ad-submit">+ Tambah iklan</button>
                    </div>
                </form>

                <div class="panel-heading mb-2">
                    <h3 class="panel-title">Daftar iklan terpasang</h3>
                    <span class="eyebrow">{{ $ads->count() }} iklan</span>
                </div>
                @forelse($ads as $ad)
                    <article class="admin-ad-item">
                        <img src="{{ $ad->imageUrl() }}" alt="{{ $ad->title }}">
                        <div class="admin-ad-copy">
                            <strong>{{ $ad->title }}</strong>
                            <span>{{ $ad->description ?: 'Tanpa keterangan' }}</span>
                            <span>{{ $ad->duration_seconds }} detik · Urutan {{ $ad->sort_order }}</span>
                        </div>
                        <div class="admin-ad-actions">
                            <span class="status-pill {{ $ad->is_active ? 'is-called' : '' }}">{{ $ad->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                            <form action="{{ route('queue.ads.toggle', $ad) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-outline-secondary btn-sm">{{ $ad->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                            </form>
                            <form action="{{ route('queue.ads.destroy', $ad) }}" method="POST" onsubmit="return confirm('Hapus iklan ini beserta gambarnya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </article>
                @empty
                    <p class="text-body-secondary small mb-0">Belum ada iklan aktif. Tambahkan gambar melalui formulir di atas.</p>
                @endforelse
            </section>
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
