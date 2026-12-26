<!DOCTYPE html>
<html lang="id" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f7fa">
    <title>Layar Antrean | Teater Film MGM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/queue-theme.css') }}" rel="stylesheet">
</head>

<body class="monitor-page">
    <header class="site-header">
        <div class="brand">
            <button type="button" class="brand-mark theme-logo-toggle" aria-label="Aktifkan mode gelap" aria-pressed="false" title="Ganti tema">
                <img class="brand-logo brand-logo-light" src="{{ asset('images/mgm-logo-light.png') }}" alt="">
                <img class="brand-logo brand-logo-dark" src="{{ asset('images/mgm-logo-dark.png') }}" alt="">
            </button>
            <a class="brand-copy" href="{{ route('queue.index') }}" aria-label="Daftar Antrean Film Dokumenter Museum Gunungapi Merapi">
                <strong>Daftar Antrean Film Dokumenter</strong>
                <span>Museum Gunungapi Merapi</span>
            </a>
        </div>

        <div class="header-center">
            @include('queue.partials.theme-toggle')
        </div>

        <div class="header-meta">
            <time id="live-date" class="header-date"></time>
            <time id="live-clock" class="header-clock">--:--:-- WIB</time>
        </div>
    </header>

    <main class="monitor-main">
        <section class="panel monitor-queue-panel" aria-label="Daftar antrean">
            <div class="panel-heading">
                <h2 class="panel-title">Daftar antrean</h2>
                <span class="waiting-count"><span id="waiting-count">{{ $waitingQueues->count() }}</span> menunggu</span>
            </div>
            <div class="table-responsive monitor-table-responsive">
                <table class="table monitor-queue-table">
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th>Instansi/Umum</th>
                            <th>Jumlah</th>
                            <th>Film dokumenter</th>
                            <th>Jam pemutaran</th>
                        </tr>
                    </thead>
                    <tbody id="monitor-queue-table" aria-live="polite">
                        @if($currentQueue)
                        <tr class="monitor-queue-table-row is-called">
                            <td><span class="status-pill is-called">Dipanggil</span></td>
                            <td>{{ $currentQueue->institution_name ?: 'Umum' }}</td>
                            <td>{{ $currentQueue->visitor_count }}</td>
                            <td>{{ $currentQueue->movie_title }}</td>
                            <td>{{ $currentQueue->session_time }}</td>
                        </tr>
                        @endif
                        @forelse($waitingQueues as $queue)
                        <tr class="monitor-queue-table-row is-waiting">
                            <td><span class="status-pill is-waiting">Menunggu</span></td>
                            <td>{{ $queue->institution_name ?: 'Umum' }}</td>
                            <td>{{ $queue->visitor_count }}</td>
                            <td>{{ $queue->movie_title }}</td>
                            <td>{{ $queue->session_time }}</td>
                        </tr>
                        @empty
                            @unless($currentQueue)
                            <tr><td colspan="5" class="text-center text-body-secondary py-4">Belum ada antrean.</td></tr>
                            @endunless
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="monitor-queue-legend" aria-label="Keterangan status antrean">
                <span><span class="status-pill is-called">Dipanggil</span> Silakan menuju pintu masuk teater.</span>
                <span><span class="status-pill is-waiting">Menunggu</span> Menunggu giliran dipanggil.</span>
            </div>
        </section>

        <section class="panel ads-panel" aria-label="Informasi dan promosi teater">
            <div class="panel-heading">
                <h2 class="panel-title">Informasi &amp; Agenda Teater MGM</h2>
                <span class="eyebrow">Museum MGM</span>
            </div>

            <div id="museum-ads" class="carousel slide d-none">
                <div id="ads-indicators" class="carousel-indicators"></div>
                <div id="ads-inner" class="carousel-inner"></div>
                <button class="carousel-control-prev d-none" type="button" data-bs-target="#museum-ads" data-bs-slide="prev" aria-label="Iklan sebelumnya">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                </button>
                <button class="carousel-control-next d-none" type="button" data-bs-target="#museum-ads" data-bs-slide="next" aria-label="Iklan berikutnya">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                </button>
            </div>
            <div id="ads-empty" class="ads-empty">
                <span>Belum ada iklan aktif. Tambahkan gambar melalui dashboard petugas.</span>
            </div>

        </section>
    </main>

    <footer class="monitor-footer">
        <section class="overflow-hidden" aria-label="Tata tertib teater">
            <div class="ticker-track">
                <div class="ticker-group">
                    <span class="eyebrow">Tata tertib teater</span>
                    <span>Simpan makanan &amp; minuman di luar teater</span>
                    <span class="ticker-dot" aria-hidden="true">●</span>
                    <span>Aktifkan mode senyap</span>
                    <span class="ticker-dot" aria-hidden="true">●</span>
                    <span>Ikuti arahan petugas MGM</span>
                </div>
                <div class="ticker-group" aria-hidden="true">
                    <span class="eyebrow">Tata tertib teater</span>
                    <span>Simpan makanan &amp; minuman di luar teater</span>
                    <span class="ticker-dot">●</span>
                    <span>Aktifkan mode senyap</span>
                    <span class="ticker-dot">●</span>
                    <span>Ikuti arahan petugas MGM</span>
                </div>
            </div>
        </section>
        <div class="monitor-copyright">Museum Gunungapi Merapi · Teater Film Dokumenter</div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const clock = document.getElementById('live-clock');
        const date = document.getElementById('live-date');
        const queueTable = document.getElementById('monitor-queue-table');
        const adsCarousel = document.getElementById('museum-ads');
        const adsInner = document.getElementById('ads-inner');
        const adsIndicators = document.getElementById('ads-indicators');
        const adsEmpty = document.getElementById('ads-empty');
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
            date.textContent = dateFormatter.format(now);
            clock.textContent = `${clockFormatter.format(now)} WIB`;
        };

        const appendText = (parent, tag, className, value) => {
            const element = document.createElement(tag);
            element.className = className;
            element.textContent = value;
            parent.append(element);
            return element;
        };

        let lastQueueSignature = null;
        let lastAdsSignature = null;

        const renderQueueTable = (currentQueue, waitingQueues) => {
            const queues = currentQueue ? [currentQueue, ...waitingQueues] : waitingQueues;
            const signature = JSON.stringify(queues.map((queue) => [
                queue.id,
                queue.institution_name,
                queue.visitor_count,
                queue.movie_title,
                queue.session_time,
                queue.status,
            ]));

            if (signature === lastQueueSignature) return;
            lastQueueSignature = signature;
            queueTable.replaceChildren();
            document.getElementById('waiting-count').textContent = waitingQueues.length;

            if (queues.length === 0) {
                const row = document.createElement('tr');
                const cell = appendText(row, 'td', 'text-center text-body-secondary py-4', 'Belum ada antrean.');
                cell.colSpan = 5;
                queueTable.append(row);
                return;
            }

            queues.forEach((queue) => {
                const row = document.createElement('tr');
                const isCalled = queue.status === 'called';
                row.className = `monitor-queue-table-row ${isCalled ? 'is-called' : 'is-waiting'}`;

                const statusCell = document.createElement('td');
                const status = document.createElement('span');
                status.className = `status-pill ${isCalled ? 'is-called' : 'is-waiting'}`;
                status.textContent = isCalled ? 'Dipanggil' : 'Menunggu';
                statusCell.append(status);
                row.append(statusCell);

                appendText(row, 'td', '', queue.institution_name || 'Umum');
                appendText(row, 'td', '', queue.visitor_count);
                appendText(row, 'td', '', queue.movie_title);
                appendText(row, 'td', '', queue.session_time);
                queueTable.append(row);
            });
        };

        const updateMonitorData = async () => {
            const response = await fetch("{{ route('queue.data') }}", {
                cache: 'no-store',
                headers: { 'Accept': 'application/json' }
            });
            if (!response.ok) throw new Error('Gagal mengambil data antrean.');

            const data = await response.json();
            renderQueueTable(data.currentQueue, data.waitingQueues);
        };

        const renderAds = (ads) => {
            const signature = JSON.stringify(ads);
            if (signature === lastAdsSignature) return;
            lastAdsSignature = signature;

            bootstrap.Carousel.getInstance(adsCarousel)?.dispose();
            adsInner.replaceChildren();
            adsIndicators.replaceChildren();

            const previousButton = adsCarousel.querySelector('.carousel-control-prev');
            const nextButton = adsCarousel.querySelector('.carousel-control-next');
            const hasMultipleAds = ads.length > 1;
            previousButton.classList.toggle('d-none', !hasMultipleAds);
            nextButton.classList.toggle('d-none', !hasMultipleAds);
            adsCarousel.classList.toggle('d-none', ads.length === 0);
            adsEmpty.classList.toggle('d-none', ads.length > 0);

            ads.forEach((ad, index) => {
                const indicator = document.createElement('button');
                indicator.type = 'button';
                indicator.dataset.bsTarget = '#museum-ads';
                indicator.dataset.bsSlideTo = String(index);
                indicator.setAttribute('aria-label', `Iklan ${index + 1}`);
                if (index === 0) {
                    indicator.classList.add('active');
                    indicator.setAttribute('aria-current', 'true');
                }
                adsIndicators.append(indicator);

                const slide = document.createElement('div');
                slide.className = `carousel-item${index === 0 ? ' active' : ''}`;
                slide.dataset.bsInterval = String(ad.duration_seconds * 1000);

                const frame = document.createElement('div');
                frame.className = 'ad-frame';
                const image = document.createElement('img');
                image.className = 'ad-image';
                image.src = ad.image_url;
                image.alt = ad.title;
                image.loading = index === 0 ? 'eager' : 'lazy';
                frame.append(image);

                const caption = document.createElement('div');
                caption.className = 'ad-caption';
                appendText(caption, 'h3', '', ad.title);
                if (ad.description) appendText(caption, 'p', '', ad.description);
                frame.append(caption);

                slide.append(frame);
                adsInner.append(slide);
            });

            if (ads.length > 0) {
                new bootstrap.Carousel(adsCarousel, {
                    interval: 8000,
                    ride: 'carousel',
                    pause: false,
                    wrap: true
                }).cycle();
            }
        };

        const updateAds = async () => {
            const response = await fetch("{{ route('queue.ads.data') }}", {
                headers: { 'Accept': 'application/json' }
            });
            if (!response.ok) throw new Error('Gagal mengambil iklan carousel.');
            const data = await response.json();
            renderAds(data.ads);
        };

        updateClock();
        updateMonitorData().catch((error) => console.error(error));
        updateAds().catch((error) => console.error(error));
        setInterval(updateClock, 1000);
        setInterval(() => updateMonitorData().catch((error) => console.error(error)), 2000);
        setInterval(() => updateAds().catch((error) => console.error(error)), 15000);
    </script>
</body>

</html>
