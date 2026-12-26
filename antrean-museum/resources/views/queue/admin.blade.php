<!DOCTYPE html>
<html lang="id" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f7fa">
    <title>Dashboard Operator | Teater Film MGM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/queue-theme.css') }}" rel="stylesheet">
    <style>
        .queue-edit-dialog {
            width: min(560px, calc(100vw - 2rem));
            max-height: calc(100vh - 2rem);
            margin: auto;
            padding: 0;
            border: 0;
            border-radius: .75rem;
            box-shadow: 0 1rem 3rem rgba(15, 23, 42, .25);
        }
        .queue-edit-dialog::backdrop {
            background: rgba(15, 23, 42, .55);
        }
    </style>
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
                <a class="sidebar-link" href="{{ request()->routeIs('queue.history') ? route('queue.admin') : '#admin-overview' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1V10Z"></path></svg>
                    Ringkasan operasional
                </a>
            </div>
            <div class="sidebar-group">
                <p class="sidebar-label">Admin / Operator Loket</p>
                <a class="sidebar-link" href="{{ request()->routeIs('queue.history') ? route('queue.admin').'#queue-controls' : '#queue-controls' }}" @unless(request()->routeIs('queue.history')) aria-current="page" @endunless>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M4 5h16M4 12h16M4 19h16"></path><circle cx="8" cy="5" r="1"></circle><circle cx="15" cy="12" r="1"></circle><circle cx="10" cy="19" r="1"></circle></svg>
                    Kontrol antrean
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
                Layar dan kiosk siap digunakan.
            </div>
        </aside>

        <main class="admin-content" id="admin-overview">
            <section class="admin-intro">
                <div>
                    <p class="page-kicker">Teater film dokumenter</p>
                    <h1 class="page-title">Kontrol antrean</h1>
                    <p class="page-description">Pantau antrean hari ini dan kelola informasi di layar teater.</p>
                </div>
                <span class="admin-online"><span class="admin-online-indicator" aria-hidden="true"></span>Loket aktif · Online</span>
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
            <div id="queue-update-success" class="alert alert-success py-2" role="status" hidden></div>

            <section class="admin-summary-grid" aria-label="Ringkasan operasional">
                <div class="admin-stats-column">
                    <section class="stats-grid" aria-label="Statistik pengunjung">
                        <article class="panel stat-card">
                            <h2>Antrean hari ini</h2>
                            <div class="stat-value"><span id="stats-today-total">{{ $stats['today']['total'] }}</span></div>
                            <div class="stat-detail">
                                Individu <span id="stats-today-individual">{{ $stats['today']['individual'] }}</span>
                                <span class="mx-1">·</span>
                                Rombongan <span id="stats-today-group">{{ $stats['today']['group'] }}</span>
                            </div>
                        </article>
                        <article class="panel stat-card">
                            <h2>Total bulan ini</h2>
                            <div class="stat-value"><span id="stats-month-total">{{ $stats['month']['total'] }}</span></div>
                            <div class="stat-detail">
                                Individu <span id="stats-month-individual">{{ $stats['month']['individual'] }}</span>
                                <span class="mx-1">·</span>
                                Rombongan <span id="stats-month-group">{{ $stats['month']['group'] }}</span>
                            </div>
                        </article>
                    </section>
                    <p class="stat-note">Statistik kategori menghitung pendaftaran; jumlah pengunjung tercatat terpisah.</p>
                </div>

                <section id="queue-controls" class="panel admin-call-panel" aria-label="Kontrol pemanggilan antrean">
                    <div>
                        <span class="eyebrow accent-text">Sedang dipanggil</span>
                        <div id="active-number" class="admin-call-name">{{ $currentQueue->queue_number ?? '---' }}</div>
                        <div id="active-name" class="admin-call-number">{{ $currentQueue->institution_name ?? $currentQueue->visitor_name ?? 'Belum ada antrean dipanggil' }}</div>
                    </div>
                    @unless(request()->routeIs('queue.history'))
                    <button id="btn-next" class="btn btn-accent admin-next-button">
                        Panggil antrean selanjutnya <span aria-hidden="true">→</span>
                    </button>
                    @endunless
                </section>
            </section>

            <section id="queue-list" class="panel admin-section">
                <div class="admin-section-head">
                    <div>
                        <h2 class="panel-title">
                            @if(request()->routeIs('queue.history'))
                            Riwayat antrean · {{ request('month') ? 'Bulan '.request('month') : 'Semua waktu' }}
                            @else
                            Daftar antrean hari ini
                            @endif
                        </h2>
                        <p>{{ $queues->count() }} antrean tercatat</p>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        @if(request()->routeIs('queue.history'))
                        <a href="{{ route('queue.admin') }}" class="btn btn-outline-secondary btn-sm">Kembali ke hari ini</a>
                        <form action="{{ route('queue.history') }}" method="GET" class="history-month-filter">
                            <label for="history-month" class="form-label mb-0">Cek data per bulan</label>
                            <input id="history-month" name="month" type="month" class="form-control form-control-sm" value="{{ request('month') }}">
                            <button type="submit" class="btn btn-outline-secondary btn-sm">Tampilkan</button>
                        </form>
                        <a href="{{ route('queue.history.export', request()->only('month')) }}" class="btn btn-outline-accent btn-sm">Unduh Excel</a>
                        @if(request()->filled('month'))
                        <a href="{{ route('queue.history') }}" class="btn btn-outline-secondary btn-sm">Semua waktu</a>
                        <form action="{{ route('queue.history.destroy-month', ['month' => request('month')]) }}" method="POST" onsubmit="return confirm('Hapus semua riwayat bulan {{ request('month') }}? Data antrean hari ini pada bulan tersebut juga dihapus dari layar TV.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">Hapus bulan {{ request('month') }}</button>
                        </form>
                        @endif
                        <form action="{{ route('queue.history.destroy-all') }}" method="POST" onsubmit="return confirm('Hapus SELURUH riwayat antrean? Ini termasuk antrean hari ini dan akan mengosongkan data pada layar TV.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus semua riwayat</button>
                        </form>
                        @else
                        <a href="{{ route('queue.history') }}" class="btn btn-outline-secondary btn-sm">Riwayat semua waktu</a>
                        <button id="btn-delete-all" class="btn btn-outline-danger btn-sm">Hapus antrean hari ini</button>
                        @endif
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table admin-table">
                        <thead>
                            <tr>
                                <th>No. antrean</th>
                                <th>Pengunjung</th>
                                <th>Instansi</th>
                                <th>Kategori</th>
                                <th>Jumlah pengunjung</th>
                                <th>Judul film</th>
                                <th>Sesi</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="admin-queue-table">
                            @forelse($queues as $queue)
                            <tr id="row-{{ $queue->id }}">
                                <td class="queue-number-cell">{{ $queue->queue_number }}</td>
                                <td>{{ $queue->visitor_name }}</td>
                                <td>{{ $queue->institution_name ?? '—' }}</td>
                                <td>{{ $queue->visitor_type === 'group' ? 'Rombongan' : 'Individu' }}</td>
                                <td>{{ $queue->visitor_count }}</td>
                                <td>{{ $queue->movie_title }}</td>
                                <td>{{ $queue->session_time }}</td>
                                <td>{{ $queue->created_at->copy()->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td>
                                <td><span class="status-pill {{ $queue->status === 'called' ? 'is-called' : ($queue->status === 'waiting' ? 'is-waiting' : '') }}">{{ ucfirst($queue->status) }}</span></td>
                                <td class="text-nowrap">
                                    @unless(request()->routeIs('queue.history'))
                                    <button
                                        class="btn btn-outline-secondary btn-sm btn-edit"
                                        data-id="{{ $queue->id }}"
                                        data-visitor-type="{{ $queue->visitor_type ?? 'individual' }}"
                                        data-institution-name="{{ $queue->institution_name }}"
                                        data-visitor-count="{{ $queue->visitor_count ?? 1 }}"
                                        data-movie-title="{{ $queue->movie_title }}"
                                        data-session-time="{{ substr((string) $queue->session_time, 0, 5) }}"
                                    >Edit</button>
                                    @endunless
                                    <button class="btn btn-outline-danger btn-sm btn-delete" data-id="{{ $queue->id }}">Hapus</button>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="10" class="text-center text-body-secondary py-4">Belum ada data antrean.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    @unless(request()->routeIs('queue.history'))
    <dialog id="queue-edit-dialog" class="queue-edit-dialog">
        <form id="queue-edit-form" method="POST" class="p-4">
            @csrf
            @method('PATCH')
            <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
                <div>
                    <h2 class="h5 mb-1">Edit data antrean</h2>
                    <p class="text-body-secondary small mb-0">Perubahan langsung tersimpan dan diperbarui pada layar TV.</p>
                </div>
                <button type="button" class="btn-close" id="queue-edit-close" aria-label="Tutup"></button>
            </div>
            <div id="queue-edit-error" class="alert alert-danger py-2" role="alert" hidden></div>
            <div class="mb-3">
                <label for="edit-visitor-type" class="form-label">Jenis pengunjung</label>
                <select id="edit-visitor-type" name="visitor_type" class="form-select" required>
                    <option value="individual">Individu</option>
                    <option value="group">Rombongan / instansi</option>
                </select>
            </div>
            <div id="edit-institution-wrapper" class="mb-3" hidden>
                <label for="edit-institution-name" class="form-label">Nama rombongan / instansi</label>
                <input id="edit-institution-name" name="institution_name" type="text" maxlength="255" class="form-control">
            </div>
            <div class="mb-3">
                <label for="edit-visitor-count" class="form-label">Jumlah pengunjung</label>
                <input id="edit-visitor-count" name="visitor_count" type="number" min="1" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="edit-movie-title" class="form-label">Judul film</label>
                <input id="edit-movie-title" name="movie_title" type="text" maxlength="255" class="form-control" required>
            </div>
            <div class="mb-4">
                <label for="edit-session-time" class="form-label">Sesi pemutaran</label>
                <input id="edit-session-time" name="session_time" type="time" step="60" class="form-control" required>
            </div>
            <div class="d-flex justify-content-end gap-2">
                <button type="button" id="queue-edit-cancel" class="btn btn-outline-secondary">Batal</button>
                <button type="submit" class="btn btn-accent">Simpan perubahan</button>
            </div>
        </form>
    </dialog>
    @endunless

    <script>
        const isHistoryPage = {{ request()->routeIs('queue.history') ? 'true' : 'false' }};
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

        const updateStats = (stats) => {
            document.getElementById('stats-today-total').textContent = stats.today.total;
            document.getElementById('stats-today-individual').textContent = stats.today.individual;
            document.getElementById('stats-today-group').textContent = stats.today.group;
            document.getElementById('stats-month-total').textContent = stats.month.total;
            document.getElementById('stats-month-individual').textContent = stats.month.individual;
            document.getElementById('stats-month-group').textContent = stats.month.group;
        };

        const appendCell = (row, value, className = 'p-3') => {
            const cell = document.createElement('td');
            cell.className = className;
            cell.textContent = value ?? '—';
            row.append(cell);
            return cell;
        };

        const renderQueues = (queues) => {
            const table = document.getElementById('admin-queue-table');
            table.replaceChildren();

            if (queues.length === 0) {
                const row = document.createElement('tr');
                const cell = appendCell(row, 'Belum ada data antrean.', 'text-center text-body-secondary py-4');
                cell.colSpan = 10;
                table.append(row);
                return;
            }

            const dateFormatter = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });

            queues.forEach((queue) => {
                const row = document.createElement('tr');
                row.id = `row-${queue.id}`;
                appendCell(row, queue.queue_number, 'queue-number-cell');
                appendCell(row, queue.visitor_name);
                appendCell(row, queue.institution_name || '—');
                appendCell(row, queue.visitor_type === 'group' ? 'Rombongan' : 'Individu');
                appendCell(row, queue.visitor_count);
                appendCell(row, queue.movie_title);
                appendCell(row, queue.session_time);
                appendCell(row, dateFormatter.format(new Date(queue.created_at)));

                const statusCell = document.createElement('td');
                statusCell.className = '';
                const badge = document.createElement('span');
                badge.className = `status-pill ${queue.status === 'waiting' ? 'is-waiting' : (queue.status === 'called' ? 'is-called' : '')}`;
                badge.textContent = queue.status.charAt(0).toUpperCase() + queue.status.slice(1);
                statusCell.append(badge);
                row.append(statusCell);

                const actionCell = document.createElement('td');
                actionCell.className = '';
                const editButton = document.createElement('button');
                editButton.className = 'btn btn-outline-secondary btn-sm btn-edit';
                editButton.dataset.id = queue.id;
                editButton.dataset.visitorType = queue.visitor_type || 'individual';
                editButton.dataset.institutionName = queue.institution_name || '';
                editButton.dataset.visitorCount = queue.visitor_count || 1;
                editButton.dataset.movieTitle = queue.movie_title || '';
                editButton.dataset.sessionTime = (queue.session_time || '').slice(0, 5);
                editButton.textContent = 'Edit';
                actionCell.append(editButton);

                const deleteButton = document.createElement('button');
                deleteButton.className = 'btn btn-outline-danger btn-sm btn-delete';
                deleteButton.dataset.id = queue.id;
                deleteButton.textContent = 'Hapus';
                deleteButton.classList.add('ms-1');
                actionCell.append(deleteButton);
                row.append(actionCell);
                table.append(row);
            });
        };

        const refreshAdminData = async () => {
            const response = await fetch("{{ route('queue.admin.data') }}", {
                headers: { 'Accept': 'application/json' }
            });
            if (!response.ok) throw new Error('Gagal memperbarui data admin.');

            const data = await response.json();
            document.getElementById('active-name').textContent =
                data.currentQueue?.institution_name || data.currentQueue?.visitor_name || '---';
            document.getElementById('active-number').textContent = data.currentQueue?.queue_number ?? '---';
            updateStats(data.stats);
            if (!isHistoryPage) renderQueues(data.queues);
        };

        document.addEventListener('click', async (event) => {
            const nextButton = event.target.closest('#btn-next');
            const deleteAllButton = event.target.closest('#btn-delete-all');
            const deleteButton = event.target.closest('.btn-delete');
            const editButton = event.target.closest('.btn-edit');

            try {
                if (editButton) {
                    const dialog = document.getElementById('queue-edit-dialog');
                    const form = document.getElementById('queue-edit-form');
                    form.action = `{{ url('/antrean/admin/queue') }}/${editButton.dataset.id}`;
                    form.elements.visitor_type.value = editButton.dataset.visitorType;
                    form.elements.institution_name.value = editButton.dataset.institutionName;
                    form.elements.visitor_count.value = editButton.dataset.visitorCount;
                    form.elements.movie_title.value = editButton.dataset.movieTitle;
                    form.elements.session_time.value = editButton.dataset.sessionTime;
                    document.getElementById('queue-edit-error').hidden = true;
                    document.getElementById('queue-update-success').hidden = true;
                    dialog.showModal();
                    document.getElementById('edit-visitor-type').dispatchEvent(new Event('change'));
                }

                if (nextButton) {
                    const response = await fetch("{{ route('queue.call') }}", {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}",
                            'Accept': 'application/json'
                        }
                    });
                    const result = await response.json();
                    if (!response.ok) throw new Error(result.message || 'Gagal memanggil antrean.');
                    if (!result.success) {
                        alert(result.message);
                        return;
                    }
                    await refreshAdminData();
                }

                if (deleteAllButton && confirm('Hapus semua antrean hari ini? Riwayat hari sebelumnya tetap tersimpan.')) {
                    const response = await fetch("{{ route('queue.destroyAll') }}", {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}",
                            'Accept': 'application/json'
                        }
                    });
                    if (!response.ok) throw new Error('Gagal menghapus antrean hari ini.');
                    await refreshAdminData();
                }

                if (deleteButton && confirm('Hapus data antrean ini?')) {
                    const response = await fetch(`{{ url('/antrean/delete') }}/${deleteButton.dataset.id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}",
                            'Accept': 'application/json'
                        }
                    });
                    if (!response.ok) throw new Error('Gagal menghapus antrean.');
                    if (isHistoryPage) deleteButton.closest('tr').remove();
                    else await refreshAdminData();
                }
            } catch (error) {
                console.error(error);
                alert(error.message);
            }
        });

        if (!isHistoryPage) {
            const dialog = document.getElementById('queue-edit-dialog');
            const form = document.getElementById('queue-edit-form');
            const visitorTypeInput = document.getElementById('edit-visitor-type');
            const institutionWrapper = document.getElementById('edit-institution-wrapper');
            const institutionInput = document.getElementById('edit-institution-name');

            const updateInstitutionField = () => {
                const isGroup = visitorTypeInput.value === 'group';
                institutionWrapper.hidden = !isGroup;
                institutionInput.required = isGroup;
                if (!isGroup) institutionInput.value = '';
            };

            visitorTypeInput.addEventListener('change', updateInstitutionField);
            document.getElementById('queue-edit-close').addEventListener('click', () => dialog.close());
            document.getElementById('queue-edit-cancel').addEventListener('click', () => dialog.close());
            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                const errorBox = document.getElementById('queue-edit-error');

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}",
                            'Accept': 'application/json'
                        },
                        body: new FormData(form)
                    });
                    const result = await response.json();
                    if (!response.ok) {
                        const firstError = Object.values(result.errors || {}).flat()[0];
                        throw new Error(firstError || result.message || 'Data antrean gagal diperbarui.');
                    }

                    dialog.close();
                    const successMessage = document.getElementById('queue-update-success');
                    successMessage.textContent = result.message;
                    successMessage.hidden = false;
                    await refreshAdminData();
                } catch (error) {
                    errorBox.textContent = error.message;
                    errorBox.hidden = false;
                }
            });
        }

        updateClock();
        setInterval(updateClock, 1000);
        if (!isHistoryPage) {
            refreshAdminData().catch((error) => console.error(error));
            setInterval(() => refreshAdminData().catch((error) => console.error(error)), 2000);
        }
    </script>
</body>

</html>
