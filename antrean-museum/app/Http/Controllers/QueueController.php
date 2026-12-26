<?php

namespace App\Http\Controllers;

use App\Exports\QueueHistoryWorkbook;
use App\Models\MuseumAd;
use App\Models\MovieTitle;
use App\Models\Queue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class QueueController extends Controller
{
    public function index()
    {
        $this->advanceExpiredQueue();
        $currentQueue = Queue::where('status', 'called')->latest()->first();
        $waitingQueues = Queue::where('status', 'waiting')->oldest()->get();

        return view('queue.index', compact('currentQueue', 'waitingQueues'));
    }

    public function monitorData(): JsonResponse
    {
        $this->advanceExpiredQueue();

        return response()->json([
            'sessionTimes' => $this->sessionTimesForToday(),
            'currentQueue' => Queue::query()
                ->where('status', 'called')
                ->latest()
                ->first([
                    'id',
                    'queue_number',
                    'visitor_name',
                    'visitor_type',
                    'institution_name',
                    'visitor_count',
                    'movie_title',
                    'session_time',
                    'status',
                    'created_at',
                ]),
            'waitingQueues' => Queue::query()
                ->where('status', 'waiting')
                ->oldest()
                ->get([
                    'id',
                    'queue_number',
                    'visitor_name',
                    'visitor_type',
                    'institution_name',
                    'visitor_count',
                    'movie_title',
                    'session_time',
                    'status',
                    'created_at',
                ]),
        ])->header('Cache-Control', 'no-store, private');
    }

    public function adsData(): JsonResponse
    {
        $ads = MuseumAd::where('is_active', true)
            ->select(['id', 'title', 'description', 'image_path', 'duration_seconds'])
            ->selectRaw('image_data IS NOT NULL AS has_database_image')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (MuseumAd $ad): array => [
                'id' => $ad->id,
                'title' => $ad->title,
                'description' => $ad->description,
                'image_url' => $ad->imageUrl(),
                'duration_seconds' => $ad->duration_seconds,
            ]);

        return response()->json(['ads' => $ads]);
    }

    public function adImage(MuseumAd $ad)
    {
        abort_if($ad->image_data === null || $ad->image_mime === null, 404);

        $imageData = base64_decode($ad->image_data, true);
        if ($imageData === false) {
            throw new RuntimeException('Data gambar iklan di database tidak valid.');
        }

        return response($imageData, 200, [
            'Content-Type' => $ad->image_mime,
            'Cache-Control' => 'public, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function admin()
    {
        [$todayStart, $todayEnd] = $this->todayRange();

        Queue::where('created_at', '<', $todayStart)
            ->whereIn('status', ['waiting', 'called'])
            ->update(['status' => 'completed']);

        $currentQueue = Queue::whereBetween('created_at', [$todayStart, $todayEnd])
            ->where('status', 'called')
            ->latest()
            ->first();
        $queues = Queue::whereBetween('created_at', [$todayStart, $todayEnd])->oldest()->get();
        $stats = $this->statistics();

        return view('queue.admin', compact('currentQueue', 'queues', 'stats'));
    }

    public function manageAds(): View
    {
        $ads = MuseumAd::query()
            ->select(['id', 'title', 'description', 'image_path', 'duration_seconds', 'sort_order', 'is_active'])
            ->selectRaw('image_data IS NOT NULL AS has_database_image')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('queue.ads', compact('ads'));
    }

    public function kiosk()
    {
        $sessionHours = self::registrationSessionHours();
        $sessionMinutes = self::registrationSessionMinutes();
        $filmTitles = MovieTitle::query()
            ->where('is_active', true)
            ->orderBy('title')
            ->get();

        return view('queue.kiosk', compact('sessionHours', 'sessionMinutes', 'filmTitles'));
    }

    public function registrationComplete(Request $request): View|RedirectResponse
    {
        $queueNumber = $request->session()->get('queue_number');
        if (! $queueNumber) {
            return redirect()->route('queue.kiosk');
        }

        $request->session()->forget('queue_number');

        return view('queue.registration-complete', compact('queueNumber'));
    }

    public function storeAd(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:120',
            'description' => 'nullable|string|max:500',
            'image' => 'required|image|mimes:jpg,jpeg,jpe,jfif,png,webp|max:2048',
            'duration_seconds' => 'required|integer|min:3|max:60',
            'sort_order' => 'nullable|integer|min:0|max:10000',
        ]);

        $adsDisk = config('filesystems.ads_disk', 'public');
        $image = $request->file('image');
        $adAttributes = [
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'duration_seconds' => (int) $validated['duration_seconds'],
            'sort_order' => isset($validated['sort_order'])
                ? (int) $validated['sort_order']
                : ((int) MuseumAd::max('sort_order') + 1),
            'is_active' => $request->boolean('is_active'),
        ];

        if ($adsDisk === 's3') {
            $imagePath = $image->storePublicly('museum-ads', $adsDisk);
            if ($imagePath === false) {
                throw new RuntimeException('Gambar iklan gagal disimpan.');
            }

            try {
                MuseumAd::create($adAttributes + ['image_path' => $imagePath]);
            } catch (Throwable $exception) {
                if (! Storage::disk($adsDisk)->delete($imagePath)) {
                    throw new RuntimeException('Iklan gagal dibuat dan file gambarnya tidak dapat dibersihkan.', 0, $exception);
                }

                throw $exception;
            }
        } else {
            $imageData = $image->get();
            if ($imageData === false) {
                throw new RuntimeException('Gambar iklan gagal dibaca.');
            }

            MuseumAd::create($adAttributes + [
                'image_path' => 'database',
                'image_data' => base64_encode($imageData),
                'image_mime' => $image->getMimeType(),
            ]);
        }

        return redirect()->route('queue.ads.manage')
            ->with('success', 'Iklan carousel berhasil ditambahkan.');
    }

    public function toggleAd(MuseumAd $ad)
    {
        $ad->is_active = ! $ad->is_active;
        $ad->save();

        return redirect()->route('queue.ads.manage')
            ->with('success', 'Status iklan carousel berhasil diperbarui.');
    }

    public function destroyAd(MuseumAd $ad)
    {
        $imagePath = $ad->image_path;
        $imageIsStoredInDatabase = $ad->image_data !== null;
        $ad->delete();

        if (! $imageIsStoredInDatabase && ! Storage::disk(config('filesystems.ads_disk', 'public'))->delete($imagePath)) {
            throw new RuntimeException('Iklan terhapus, tetapi file gambarnya gagal dihapus.');
        }

        return redirect()->route('queue.ads.manage')
            ->with('success', 'Iklan carousel berhasil dihapus.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'visitor_type' => 'required|in:individual,group',
            'institution_name' => 'required_if:visitor_type,group|nullable|string|max:255',
            'visitor_count' => 'required|integer|min:1',
            'movie_title' => [
                'required', 'string', 'max:255',
                Rule::in(MovieTitle::query()->where('is_active', true)->pluck('title')->all()),
            ],
            'session_hour' => ['required', Rule::in(self::registrationSessionHours())],
            'session_minute' => ['required', Rule::in(self::registrationSessionMinutes())],
        ]);

        $sessionTime = $validated['session_hour'].':'.$validated['session_minute'].' WIB';

        if ($validated['visitor_type'] === 'group') {
            $institutionName = trim($validated['institution_name']);
            [$todayStart, $todayEnd] = $this->todayRange();
            $alreadyRegistered = Queue::whereBetween('created_at', [$todayStart, $todayEnd])
                ->where('visitor_type', 'group')
                ->where('session_time', $sessionTime)
                ->whereRaw('LOWER(institution_name) = ?', [mb_strtolower($institutionName)])
                ->exists();

            if ($alreadyRegistered) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Instansi ini sudah terdaftar pada sesi tersebut hari ini.');
            }

            $validated['institution_name'] = $institutionName;
        } else {
            $validated['institution_name'] = null;
        }

        $latestQueue = Queue::latest()->first();
        $number = 1;
        if ($latestQueue && $latestQueue->queue_number) {
            $number = intval(str_replace('A-', '', $latestQueue->queue_number)) + 1;
        }

        $queueNumber = 'A-'.sprintf('%03d', $number);

        Queue::create([
            'queue_number' => $queueNumber,
            'visitor_name' => $validated['visitor_type'] === 'group' ? 'Rombongan' : 'Pengunjung',
            'visitor_type' => $validated['visitor_type'],
            'institution_name' => $validated['institution_name'],
            'visitor_count' => $validated['visitor_count'],
            'movie_title' => $validated['movie_title'],
            'session_time' => $sessionTime,
            'status' => 'waiting',
        ]);

        return redirect()->route('queue.registration.complete')->with('queue_number', $queueNumber);
    }

    public function updateTodayQueue(Request $request, int $id): JsonResponse
    {
        [$todayStart, $todayEnd] = $this->todayRange();
        $queue = Queue::query()
            ->whereBetween('created_at', [$todayStart, $todayEnd])
            ->findOrFail($id);

        if ($request->input('visitor_type') === 'group' && is_string($request->input('institution_name'))) {
            $request->merge(['institution_name' => trim($request->input('institution_name'))]);
        }

        $validated = $request->validate([
            'visitor_type' => 'required|in:individual,group',
            'institution_name' => 'required_if:visitor_type,group|nullable|string|max:255',
            'visitor_count' => 'required|integer|min:1',
            'movie_title' => 'required|string|max:255',
            'session_time' => 'required|date_format:H:i',
        ]);
        $sessionTime = $validated['session_time'].' WIB';
        $institutionName = $validated['visitor_type'] === 'group'
            ? trim($validated['institution_name'])
            : null;

        if ($validated['visitor_type'] === 'group') {
            $duplicateExists = Queue::query()
                ->whereBetween('created_at', [$todayStart, $todayEnd])
                ->where('id', '!=', $queue->id)
                ->where('visitor_type', 'group')
                ->where('session_time', $sessionTime)
                ->whereRaw('LOWER(institution_name) = ?', [mb_strtolower($institutionName)])
                ->exists();

            if ($duplicateExists) {
                return response()->json([
                    'message' => 'Instansi ini sudah terdaftar pada sesi tersebut hari ini.',
                    'errors' => ['institution_name' => ['Instansi ini sudah terdaftar pada sesi tersebut hari ini.']],
                ], 422);
            }
        }

        $queue->update([
            'visitor_name' => $validated['visitor_type'] === 'group' ? 'Rombongan' : 'Pengunjung',
            'visitor_type' => $validated['visitor_type'],
            'institution_name' => $institutionName,
            'visitor_count' => $validated['visitor_count'],
            'movie_title' => $validated['movie_title'],
            'session_time' => $sessionTime,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data antrean berhasil diperbarui.',
        ]);
    }

    public function callNext()
    {
        [$todayStart, $todayEnd] = $this->todayRange();
        $nextQueue = DB::transaction(
            fn (): ?Queue => $this->advanceQueueForToday($todayStart, $todayEnd)
        );

        if ($nextQueue) {
            $nextQueue->update(['status' => 'called']);

            return response()->json([
                'success' => true,
                'data' => $nextQueue,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Antrean sudah habis!',
        ]);
    }

    public function getData()
    {
        $this->advanceExpiredQueue();
        [$todayStart, $todayEnd] = $this->todayRange();

        return response()->json([
            'currentQueue' => Queue::whereBetween('created_at', [$todayStart, $todayEnd])
                ->where('status', 'called')
                ->latest()
                ->first(),
            'waitingQueues' => Queue::whereBetween('created_at', [$todayStart, $todayEnd])
                ->where('status', 'waiting')
                ->oldest()
                ->get(),
            'queues' => Queue::whereBetween('created_at', [$todayStart, $todayEnd])->oldest()->get(),
            'stats' => $this->statistics(),
        ]);
    }

    public function destroy($id)
    {
        $queue = Queue::findOrFail($id);
        $queue->delete();

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Antrean berhasil dihapus.',
            ]);
        }

        return redirect()->route('queue.admin')->with('success', 'Antrean berhasil dihapus.');
    }

    public function destroyAll()
    {
        [$todayStart, $todayEnd] = $this->todayRange();
        Queue::whereBetween('created_at', [$todayStart, $todayEnd])->delete();

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Semua antrean hari ini berhasil dihapus.',
            ]);
        }

        return redirect()->route('queue.admin')->with('success', 'Semua antrean hari ini berhasil dihapus.');
    }

    public function history(Request $request)
    {
        $validated = $request->validate(['month' => 'sometimes|nullable|date_format:Y-m']);

        $queues = $this->historyQuery($validated['month'] ?? null)->latest()->get();
        [$todayStart, $todayEnd] = $this->todayRange();
        $currentQueue = Queue::whereBetween('created_at', [$todayStart, $todayEnd])
            ->where('status', 'called')
            ->latest()
            ->first();
        $stats = $this->statistics();

        return view('queue.admin', compact('currentQueue', 'queues', 'stats'));
    }

    public function destroyHistoryMonth(Request $request, string $month): RedirectResponse
    {
        $request->merge(['month' => $month]);
        $validated = $request->validate(['month' => 'required|date_format:Y-m']);
        $deleted = $this->historyQuery($validated['month'])->delete();

        return redirect()->route('queue.history', ['month' => $validated['month']])
            ->with('success', $deleted.' antrean pada '.$validated['month'].' berhasil dihapus.');
    }

    public function destroyHistoryAll(): RedirectResponse
    {
        $deleted = Queue::query()->delete();

        return redirect()->route('queue.history')
            ->with('success', $deleted.' data antrean dari seluruh waktu berhasil dihapus.');
    }

    public function exportHistory(Request $request)
    {
        $validated = $request->validate(['month' => 'sometimes|nullable|date_format:Y-m']);
        $month = $validated['month'] ?? null;
        $queues = $this->historyQuery($month)->latest()->get();
        $path = QueueHistoryWorkbook::create($queues);
        $filename = $month
            ? 'riwayat-antrean-'.$month.'.xlsx'
            : 'riwayat-antrean-semua-waktu-'.Carbon::now('Asia/Jakarta')->format('Y-m-d').'.xlsx';

        return response()->download(
            $path,
            $filename,
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        )->deleteFileAfterSend(true);
    }

    private function historyQuery(?string $month = null): Builder
    {
        $query = Queue::query();
        if ($month === null) {
            return $query;
        }

        $selectedMonth = Carbon::createFromFormat('!Y-m', $month, 'Asia/Jakarta');

        return $query->whereBetween('created_at', [
            $selectedMonth->copy()->startOfMonth()->utc(),
            $selectedMonth->copy()->endOfMonth()->utc(),
        ]);
    }

    private function advanceExpiredQueue(): void
    {
        [$todayStart, $todayEnd] = $this->todayRange();

        DB::transaction(function () use ($todayStart, $todayEnd): void {
            $currentQueue = Queue::query()
                ->whereBetween('created_at', [$todayStart, $todayEnd])
                ->where('status', 'called')
                ->latest()
                ->lockForUpdate()
                ->first();

            if (! $currentQueue) {
                return;
            }

            $calledAt = Carbon::parse($currentQueue->called_at ?? $currentQueue->updated_at, 'UTC');
            if ($calledAt->gt(Carbon::now('UTC')->subMinutes(30))) {
                return;
            }

            $this->advanceQueueForToday($todayStart, $todayEnd);
        });
    }

    private function advanceQueueForToday(Carbon $todayStart, Carbon $todayEnd): ?Queue
    {
        Queue::query()
            ->whereBetween('created_at', [$todayStart, $todayEnd])
            ->where('status', 'called')
            ->update(['status' => 'completed']);

        $nextQueue = Queue::query()
            ->whereBetween('created_at', [$todayStart, $todayEnd])
            ->where('status', 'waiting')
            ->oldest()
            ->lockForUpdate()
            ->first();

        if ($nextQueue) {
            $nextQueue->update([
                'status' => 'called',
                'called_at' => Carbon::now('UTC'),
            ]);
        }

        return $nextQueue;
    }

    private function sessionTimesForToday()
    {
        [$todayStart, $todayEnd] = $this->todayRange();

        return Queue::query()
            ->whereBetween('created_at', [$todayStart, $todayEnd])
            ->whereNotNull('session_time')
            ->distinct()
            ->orderBy('session_time')
            ->pluck('session_time');
    }

    /**
     * @return list<string>
     */
    private static function registrationSessionHours(): array
    {
        return array_map(
            static fn (int $hour): string => sprintf('%02d', $hour),
            range(8, 15),
        );
    }

    /**
     * @return list<string>
     */
    private static function registrationSessionMinutes(): array
    {
        return array_map(
            static fn (int $minute): string => sprintf('%02d', $minute),
            range(5, 55, 5),
        );
    }

    private function statistics(): array
    {
        [$todayStart, $todayEnd] = $this->todayRange();
        [$monthStart, $monthEnd] = $this->monthRange();

        return [
            'today' => $this->countsBetween($todayStart, $todayEnd),
            'month' => $this->countsBetween($monthStart, $monthEnd),
        ];
    }

    private function todayRange(): array
    {
        $today = Carbon::now('Asia/Jakarta');

        return [
            $today->copy()->startOfDay()->utc(),
            $today->copy()->endOfDay()->utc(),
        ];
    }

    private function monthRange(): array
    {
        $month = Carbon::now('Asia/Jakarta');

        return [
            $month->copy()->startOfMonth()->utc(),
            $month->copy()->endOfMonth()->utc(),
        ];
    }

    private function countsBetween($start, $end): array
    {
        $counts = Queue::whereBetween('created_at', [$start, $end])
            ->selectRaw('visitor_type, COUNT(*) as total')
            ->groupBy('visitor_type')
            ->pluck('total', 'visitor_type');

        $individuals = (int) $counts->get('individual', 0);
        $groups = (int) $counts->get('group', 0);

        return [
            'total' => $individuals + $groups,
            'individual' => $individuals,
            'group' => $groups,
        ];
    }
}
