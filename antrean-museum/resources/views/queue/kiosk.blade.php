<!DOCTYPE html>
<html lang="id" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f7fa">
    <title>Pendaftaran Mandiri | Teater Film MGM</title>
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
        <section class="panel kiosk-card">
            <p class="page-kicker">Pendaftaran mandiri</p>
            <h1 class="page-title">Registrasi Antrean Teater Film</h1>
            <p class="page-description">Pilih film dan sesi, lalu isi data pendaftaran antrean.</p>

            @if(session('error'))
            <div class="alert alert-danger p-3 mt-4 mb-0" role="alert">{{ session('error') }}</div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger p-3 mt-4 mb-0" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('queue.store') }}" method="POST" class="mt-4">
                @csrf

                <section aria-labelledby="visitor-section-title">
                    <h2 id="visitor-section-title" class="kiosk-step-title">
                        <span class="kiosk-step-number" aria-hidden="true">1</span>
                        <span>Data pengunjung</span>
                    </h2>
                    <div class="mb-3">
                        <label for="visitor_type" class="form-label">Jenis pengunjung</label>
                        <select id="visitor_type" name="visitor_type" required class="form-select">
                            <option value="individual" @selected(old('visitor_type', 'individual') === 'individual')>Individu / keluarga</option>
                            <option value="group" @selected(old('visitor_type') === 'group')>Rombongan / instansi</option>
                        </select>
                    </div>

                    <div id="institution-field" class="mb-3" @if(old('visitor_type') !== 'group') hidden @endif>
                        <label for="institution_name" class="form-label">Nama instansi / rombongan</label>
                        <input id="institution_name" type="text" name="institution_name" maxlength="255" placeholder="Contoh: SMP Negeri 1" class="form-control" value="{{ old('institution_name') }}">
                        <div class="form-text">Satu instansi hanya dapat mendaftar satu sesi per hari.</div>
                    </div>
                    <div class="mb-3">
                        <label for="visitor_count" class="form-label">Jumlah pengunjung</label>
                        <input id="visitor_count" type="number" name="visitor_count" min="1" step="1" required class="form-control" value="{{ old('visitor_count', 1) }}">
                    </div>
                </section>

                <hr class="kiosk-divider">

                <section aria-labelledby="movie-section-title">
                    <h2 id="movie-section-title" class="kiosk-step-title">
                        <span class="kiosk-step-number" aria-hidden="true">2</span>
                        <span>Pilih film dokumenter</span>
                    </h2>
                    <div class="selection-options">
                        @foreach($filmTitles as $filmTitle)
                            <label class="choice-card">
                                <input type="radio" name="movie_title" value="{{ $filmTitle->title }}" required @checked(old('movie_title', $loop->first ? $filmTitle->title : '') === $filmTitle->title)>
                                <span class="choice-title">{{ $filmTitle->title }}</span>
                                <span class="choice-meta">Film dokumenter</span>
                            </label>
                        @endforeach
                    </div>
                </section>

                <hr class="kiosk-divider">

                <section aria-labelledby="session-section-title">
                    <h2 id="session-section-title" class="kiosk-step-title">
                        <span class="kiosk-step-number" aria-hidden="true">3</span>
                        <span>Pilih sesi pemutaran</span>
                    </h2>
                    <div class="row g-2 mb-3">
                        <div class="col-sm-6">
                            <label for="session_hour" class="form-label">Jam</label>
                            <select id="session_hour" name="session_hour" required class="form-select">
                                <option value="">--</option>
                                @foreach($sessionHours as $sessionHour)
                                    <option value="{{ $sessionHour }}" @selected(old('session_hour') === $sessionHour)>{{ $sessionHour }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label for="session_minute" class="form-label">Menit</label>
                            <select id="session_minute" name="session_minute" required class="form-select">
                                <option value="">--</option>
                                @foreach($sessionMinutes as $sessionMinute)
                                    <option value="{{ $sessionMinute }}" @selected(old('session_minute') === $sessionMinute)>{{ $sessionMinute }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </section>

                <hr class="kiosk-divider">

                <button type="submit" class="btn btn-accent kiosk-submit w-100">
                    <span>Ambil nomor antrean</span>
                    <span class="kiosk-submit-arrow" aria-hidden="true">→</span>
                </button>
                <p class="form-text small mb-0 mt-2">Nomor antrean akan ditampilkan setelah pendaftaran berhasil.</p>
            </form>
        </section>
    </main>

    <script>
        const categorySelect = document.getElementById('visitor_type');
        const institutionField = document.getElementById('institution-field');
        const institutionInput = document.getElementById('institution_name');

        const updateCategoryFields = () => {
            const isGroup = categorySelect.value === 'group';
            institutionField.hidden = !isGroup;
            institutionInput.required = isGroup;
        };

        categorySelect.addEventListener('change', updateCategoryFields);
        updateCategoryFields();
    </script>
</body>

</html>
