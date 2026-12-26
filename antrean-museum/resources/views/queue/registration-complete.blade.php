<!DOCTYPE html>
<html lang="id" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f7fa">
    <title>Pendaftaran Selesai | Teater Film MGM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/queue-theme.css') }}" rel="stylesheet">
</head>

<body class="kiosk-page">
    <header class="site-header">
        <div class="brand">
            <button type="button" class="brand-mark theme-logo-toggle" aria-label="Aktifkan mode gelap" aria-pressed="false" title="Ganti tema">
                <img class="brand-logo brand-logo-light" src="{{ asset('images/mgm-logo-light.png') }}" alt="">
                <img class="brand-logo brand-logo-dark" src="{{ asset('images/mgm-logo-dark.png') }}" alt="">
            </button>
            <span class="brand-copy">
                <strong>MUSEUM GUNUNGAPI MERAPI</strong>
                <span>Teater Film Dokumenter</span>
            </span>
        </div>

        <div class="header-center">
            <nav class="site-nav" aria-label="Navigasi halaman">
                <a href="{{ route('queue.index') }}">Layar TV</a>
                <a href="{{ route('queue.kiosk') }}" aria-current="page">Form</a>
                <a href="{{ route('queue.admin') }}">Admin</a>
            </nav>
            @include('queue.partials.theme-toggle')
        </div>

        <div class="header-meta">
            <span class="header-date">Pendaftaran Antrean Film</span>
            <time class="header-date">{{ now()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}</time>
        </div>
    </header>

    <main class="kiosk-main">
        <section class="panel kiosk-card text-center" aria-labelledby="registration-complete-title">
            <p class="page-kicker">Pendaftaran mandiri</p>
            <h1 id="registration-complete-title" class="page-title">Pendaftaran selesai</h1>
            <p class="page-description">Form pendaftaran berhasil dikirim.</p>
            <p class="mt-4 mb-1">Nomor antrean Anda</p>
            <strong class="d-block fs-1 mb-4">{{ $queueNumber }}</strong>
            <a href="{{ route('queue.kiosk') }}" class="btn btn-accent kiosk-submit w-100">
                Isi data pengunjung lainnya
            </a>
        </section>
    </main>
</body>

</html>
