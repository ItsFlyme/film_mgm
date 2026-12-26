<?php

namespace Tests\Feature;

use App\Exports\QueueHistoryWorkbook;
use App\Models\MuseumAd;
use App\Models\Queue;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class QueueRegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['username' => 'operator']));
    }

    public function test_kiosk_saves_group_category_and_institution(): void
    {
        $response = $this->post(route('queue.store'), [
            'visitor_type' => 'group',
            'institution_name' => 'SMP Negeri 1',
            'visitor_count' => 12,
            'movie_title' => 'Jejak Sejarah Nusantara',
            'session_hour' => '08',
            'session_minute' => '05',
        ]);

        $response->assertRedirect(route('queue.registration.complete'))
            ->assertSessionHas('queue_number', 'A-001');
        $this->assertDatabaseHas('queues', [
            'queue_number' => 'A-001',
            'visitor_name' => 'Rombongan',
            'visitor_type' => 'group',
            'institution_name' => 'SMP Negeri 1',
            'visitor_count' => 12,
            'session_time' => '08:05 WIB',
        ]);
    }

    public function test_kiosk_requires_a_positive_visitor_count(): void
    {
        $this->from(route('queue.kiosk'))->post(route('queue.store'), [
            'visitor_type' => 'individual',
            'visitor_count' => 0,
            'movie_title' => 'Eksplorasi Gunung Merapi',
            'session_hour' => '10',
            'session_minute' => '05',
        ])->assertRedirect(route('queue.kiosk'))
            ->assertSessionHasErrors('visitor_count');

        $this->assertDatabaseCount('queues', 0);
    }

    public function test_same_institution_cannot_register_for_the_same_session_twice(): void
    {
        Queue::create([
            'queue_number' => 'A-001',
            'visitor_name' => 'Rina',
            'visitor_type' => 'group',
            'institution_name' => 'SMP Negeri 1',
            'movie_title' => 'Jejak Sejarah Nusantara',
            'session_time' => '10:05 WIB',
            'status' => 'waiting',
        ]);

        $response = $this->from(route('queue.kiosk'))->post(route('queue.store'), [
            'visitor_type' => 'group',
            'institution_name' => 'smp negeri 1',
            'visitor_count' => 8,
            'movie_title' => 'Eksplorasi Gunung Merapi',
            'session_hour' => '10',
            'session_minute' => '05',
        ]);

        $response->assertRedirect(route('queue.kiosk'))
            ->assertSessionHas('error');
        $this->assertDatabaseCount('queues', 1);
    }

    public function test_different_institutions_can_register_for_the_same_session(): void
    {
        Queue::create([
            'queue_number' => 'A-001',
            'visitor_name' => 'Rina',
            'visitor_type' => 'group',
            'institution_name' => 'SMP Negeri 1',
            'movie_title' => 'Jejak Sejarah Nusantara',
            'session_time' => '10:05 WIB',
            'status' => 'waiting',
        ]);

        $this->post(route('queue.store'), [
            'visitor_type' => 'group',
            'institution_name' => 'SMP Negeri 2',
            'visitor_count' => 8,
            'movie_title' => 'Jejak Sejarah Nusantara',
            'session_hour' => '10',
            'session_minute' => '05',
        ])->assertRedirect(route('queue.registration.complete'))
            ->assertSessionHas('queue_number', 'A-002');

        $this->assertDatabaseCount('queues', 2);
    }

    public function test_successful_registration_shows_completion_page_with_link_back_to_form(): void
    {
        $response = $this->withSession(['queue_number' => 'A-001'])
            ->get(route('queue.registration.complete'));

        $response->assertOk()
            ->assertSee('Pendaftaran selesai')
            ->assertSee('A-001')
            ->assertSee('Isi data pengunjung lainnya')
            ->assertSee('href="'.route('queue.kiosk').'"', false);
    }

    public function test_new_registration_is_available_to_the_tv_data_feed_without_reloading_the_page(): void
    {
        $this->post(route('queue.store'), [
            'visitor_type' => 'individual',
            'visitor_count' => 3,
            'movie_title' => 'Eksplorasi Gunung Merapi',
            'session_hour' => '10',
            'session_minute' => '30',
        ])->assertRedirect(route('queue.registration.complete'));

        $this->getJson(route('queue.data'))
            ->assertOk()
            ->assertJsonPath('waitingQueues.0.queue_number', 'A-001')
            ->assertJsonPath('waitingQueues.0.visitor_count', 3)
            ->assertJsonPath('waitingQueues.0.session_time', '10:30 WIB');
    }

    public function test_completion_page_redirects_to_form_without_registration_number(): void
    {
        $this->get(route('queue.registration.complete'))
            ->assertRedirect(route('queue.kiosk'));
    }

    public function test_kiosk_page_uses_a_visitor_type_dropdown_and_count_input(): void
    {
        $this->get(route('queue.kiosk'))
            ->assertOk()
            ->assertSee('<select id="visitor_type" name="visitor_type" required class="form-select">', false)
            ->assertSee('id="institution-field"', false)
            ->assertSee('id="visitor_count" type="number" name="visitor_count" min="1"', false)
            ->assertDontSee('name="visitor_name"', false);
    }

    public function test_kiosk_page_offers_five_minute_sessions_between_eight_and_fifteen(): void
    {
        $this->get(route('queue.kiosk'))
            ->assertOk()
            ->assertSee('<select id="session_hour" name="session_hour" required class="form-select">', false)
            ->assertSee('<select id="session_minute" name="session_minute" required class="form-select">', false)
            ->assertSee('<option value="">--</option>', false)
            ->assertSee('value="08"', false)
            ->assertSee('value="15"', false)
            ->assertSee('value="05"', false)
            ->assertSee('value="55"', false)
            ->assertSee('>08</option>', false)
            ->assertSee('>15</option>', false)
            ->assertSee('>05</option>', false)
            ->assertSee('>55</option>', false)
            ->assertDontSee('interval 5 menit')
            ->assertDontSee('<option value="07"', false)
            ->assertDontSee('<option value="16"', false)
            ->assertDontSee('<option value="00"', false)
            ->assertDontSee('<option value="60"', false);
    }

    public function test_kiosk_rejects_session_times_outside_the_available_five_minute_slots(): void
    {
        foreach ([['07', '05'], ['16', '05'], ['08', '00'], ['08', '07'], ['15', '60']] as [$hour, $minute]) {
            $this->from(route('queue.kiosk'))->post(route('queue.store'), [
                'visitor_type' => 'individual',
                'visitor_count' => 1,
                'movie_title' => 'Eksplorasi Gunung Merapi',
                'session_hour' => $hour,
                'session_minute' => $minute,
            ])->assertRedirect(route('queue.kiosk'))
                ->assertSessionHasErrors($hour < '08' || $hour > '15' ? 'session_hour' : 'session_minute');
        }

        $this->assertDatabaseCount('queues', 0);
    }

    public function test_admin_queue_list_displays_custom_session_time(): void
    {
        Queue::create([
            'queue_number' => 'A-001',
            'visitor_name' => 'Pengunjung',
            'session_time' => '17:42 WIB',
        ]);

        $this->get(route('queue.admin'))
            ->assertOk()
            ->assertSee('17:42 WIB')
            ->assertSee('class="btn btn-outline-secondary btn-sm btn-edit"', false)
            ->assertSee('id="queue-edit-dialog"', false);
    }

    public function test_statistics_count_individual_and_group_registrations(): void
    {
        Queue::create([
            'queue_number' => 'A-001',
            'visitor_name' => 'Ayu',
            'visitor_type' => 'individual',
        ]);
        Queue::create([
            'queue_number' => 'A-002',
            'visitor_name' => 'Rina',
            'visitor_type' => 'group',
            'institution_name' => 'SMP Negeri 1',
        ]);

        $this->getJson(route('queue.admin.data'))
            ->assertOk()
            ->assertJsonPath('stats.today.total', 2)
            ->assertJsonPath('stats.today.individual', 1)
            ->assertJsonPath('stats.today.group', 1);
    }

    public function test_today_statistics_use_the_jakarta_calendar_day(): void
    {
        $localMidnightUtc = Carbon::now('Asia/Jakarta')->startOfDay()->utc();

        $previousDayQueue = Queue::create(['queue_number' => 'A-001', 'visitor_name' => 'Hari lalu']);
        $previousDayQueue->created_at = $localMidnightUtc->copy()->subSecond();
        $previousDayQueue->save();

        $todayQueue = Queue::create(['queue_number' => 'A-002', 'visitor_name' => 'Hari ini']);
        $todayQueue->created_at = $localMidnightUtc->copy()->addSecond();
        $todayQueue->save();

        $this->getJson(route('queue.admin.data'))
            ->assertOk()
            ->assertJsonCount(1, 'queues')
            ->assertJsonPath('queues.0.queue_number', 'A-002')
            ->assertJsonPath('stats.today.total', 1);
    }

    public function test_history_export_returns_an_xlsx_download(): void
    {
        $this->get(route('queue.history.export'))
            ->assertDownload('riwayat-antrean-semua-waktu-'.Carbon::now('Asia/Jakarta')->format('Y-m-d').'.xlsx');
    }

    public function test_history_export_can_be_filtered_to_a_month(): void
    {
        $this->get(route('queue.history.export', ['month' => '2026-11']))
            ->assertDownload('riwayat-antrean-2026-11.xlsx');
    }

    public function test_promotion_editor_does_not_load_database_image_blobs(): void
    {
        MuseumAd::create([
            'title' => 'Iklan dengan gambar database',
            'image_path' => 'database',
            'image_data' => base64_encode('image bytes'),
            'image_mime' => 'image/jpeg',
        ]);

        $response = $this->get(route('queue.ads.manage'))->assertOk();
        $loadedAd = $response->viewData('ads')->first();

        $this->assertArrayNotHasKey('image_data', $loadedAd->getAttributes());
        $this->assertSame(route('queue.ads.image', $loadedAd), $loadedAd->imageUrl());
    }

    public function test_history_page_links_to_admin_controls_and_promotion_editor(): void
    {
        $this->get(route('queue.history'))
            ->assertOk()
            ->assertSee('href="'.route('queue.admin').'#queue-controls"', false)
            ->assertSee('href="'.route('queue.ads.manage').'"', false)
            ->assertSee('Hapus semua riwayat');

        $this->get(route('queue.history', ['month' => '2026-11']))
            ->assertOk()
            ->assertSee('Hapus bulan 2026-11');

        $this->get(route('queue.ads.manage'))
            ->assertOk()
            ->assertSee('id="carousel-management"', false);
    }

    public function test_editing_todays_queue_updates_the_tv_feed_and_preserves_queue_status(): void
    {
        $queue = Queue::create([
            'queue_number' => 'A-001',
            'visitor_name' => 'Pengunjung',
            'visitor_type' => 'individual',
            'visitor_count' => 1,
            'movie_title' => 'Film lama',
            'session_time' => '10:00 WIB',
            'status' => 'waiting',
        ]);

        $this->patchJson(route('queue.admin.queue.update', ['id' => $queue->id]), [
            'visitor_type' => 'group',
            'institution_name' => '  SMP Negeri 1  ',
            'visitor_count' => 24,
            'movie_title' => 'Film baru',
            'session_time' => '11:25',
        ])->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('queues', [
            'id' => $queue->id,
            'queue_number' => 'A-001',
            'visitor_name' => 'Rombongan',
            'visitor_type' => 'group',
            'institution_name' => 'SMP Negeri 1',
            'visitor_count' => 24,
            'movie_title' => 'Film baru',
            'session_time' => '11:25 WIB',
            'status' => 'waiting',
        ]);

        $this->getJson(route('queue.data'))
            ->assertOk()
            ->assertJsonPath('waitingQueues.0.institution_name', 'SMP Negeri 1')
            ->assertJsonPath('waitingQueues.0.visitor_count', 24)
            ->assertJsonPath('waitingQueues.0.movie_title', 'Film baru')
            ->assertJsonPath('waitingQueues.0.session_time', '11:25 WIB');
    }

    public function test_admin_can_edit_a_called_queue_and_tv_receives_the_updated_values(): void
    {
        $queue = Queue::create([
            'queue_number' => 'A-001',
            'visitor_name' => 'Pengunjung',
            'visitor_type' => 'individual',
            'visitor_count' => 1,
            'movie_title' => 'Film lama',
            'session_time' => '10:00 WIB',
            'status' => 'called',
            'called_at' => Carbon::now('UTC'),
        ]);

        $this->patchJson(route('queue.admin.queue.update', ['id' => $queue->id]), [
            'visitor_type' => 'individual',
            'visitor_count' => 4,
            'movie_title' => 'Film diperbarui',
            'session_time' => '12:15',
        ])->assertOk();

        $this->getJson(route('queue.data'))
            ->assertOk()
            ->assertJsonPath('currentQueue.queue_number', 'A-001')
            ->assertJsonPath('currentQueue.status', 'called')
            ->assertJsonPath('currentQueue.visitor_count', 4)
            ->assertJsonPath('currentQueue.movie_title', 'Film diperbarui')
            ->assertJsonPath('currentQueue.session_time', '12:15 WIB');
    }

    public function test_call_next_advances_the_queue_and_records_the_call_time(): void
    {
        Queue::create([
            'queue_number' => 'A-001',
            'status' => 'called',
            'called_at' => Carbon::now('UTC')->subMinutes(5),
        ]);
        $nextQueue = Queue::create([
            'queue_number' => 'A-002',
            'status' => 'waiting',
        ]);

        $this->postJson(route('queue.call'))
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.queue_number', 'A-002');

        $this->assertDatabaseHas('queues', [
            'queue_number' => 'A-001',
            'status' => 'completed',
        ]);
        $this->assertSame('called', $nextQueue->fresh()->status);
        $this->assertNotNull($nextQueue->fresh()->called_at);
    }

    public function test_queue_edit_rejects_records_from_a_different_day(): void
    {
        $queue = Queue::create([
            'queue_number' => 'A-001',
            'visitor_name' => 'Pengunjung',
            'visitor_type' => 'individual',
            'visitor_count' => 1,
            'movie_title' => 'Film lama',
            'session_time' => '10:00 WIB',
        ]);
        $queue->created_at = Carbon::now('Asia/Jakarta')->subDay()->utc();
        $queue->save();

        $this->patchJson(route('queue.admin.queue.update', ['id' => $queue->id]), [
            'visitor_type' => 'individual',
            'visitor_count' => 2,
            'movie_title' => 'Film baru',
            'session_time' => '11:25',
        ])->assertNotFound();

        $this->assertDatabaseHas('queues', [
            'id' => $queue->id,
            'movie_title' => 'Film lama',
        ]);
    }

    public function test_monthly_history_deletion_only_removes_the_selected_month(): void
    {
        $novemberQueue = Queue::create(['queue_number' => 'A-001', 'visitor_name' => 'November']);
        $novemberQueue->created_at = Carbon::create(2026, 11, 18, 12, 0, 0, 'Asia/Jakarta')->utc();
        $novemberQueue->save();
        $decemberQueue = Queue::create(['queue_number' => 'A-002', 'visitor_name' => 'Desember']);
        $decemberQueue->created_at = Carbon::create(2026, 12, 18, 12, 0, 0, 'Asia/Jakarta')->utc();
        $decemberQueue->save();

        $this->delete(route('queue.history.destroy-month', ['month' => '2026-11']))
            ->assertRedirect(route('queue.history', ['month' => '2026-11']))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('queues', ['id' => $novemberQueue->id]);
        $this->assertDatabaseHas('queues', ['id' => $decemberQueue->id]);
    }

    public function test_delete_all_history_removes_today_and_older_queues_from_tv_data(): void
    {
        $oldQueue = Queue::create(['queue_number' => 'A-001', 'visitor_name' => 'Lama']);
        $oldQueue->created_at = Carbon::now('Asia/Jakarta')->subMonth()->utc();
        $oldQueue->save();
        Queue::create([
            'queue_number' => 'A-002',
            'visitor_name' => 'Hari ini',
            'status' => 'waiting',
        ]);

        $this->delete(route('queue.history.destroy-all'))
            ->assertRedirect(route('queue.history'))
            ->assertSessionHas('success');

        $this->assertDatabaseCount('queues', 0);
        $this->getJson(route('queue.data'))
            ->assertOk()
            ->assertJsonPath('currentQueue', null)
            ->assertJsonPath('waitingQueues', [])
            ->assertJsonPath('sessionTimes', []);
    }

    public function test_export_workbook_is_a_valid_xlsx_archive(): void
    {
        Queue::create([
            'queue_number' => 'A-001',
            'visitor_name' => 'Rina',
            'visitor_type' => 'group',
            'institution_name' => 'Museum & Sejarah',
            'visitor_count' => 12,
            'session_time' => '17:42 WIB',
        ]);

        $path = QueueHistoryWorkbook::create(Queue::all());
        $archive = new \ZipArchive;

        try {
            $this->assertTrue($archive->open($path) === true);
            $this->assertSame(sys_get_temp_dir(), dirname($path));
            $workbook = $archive->getFromName('xl/workbook.xml');
            $this->assertNotFalse($workbook);
            $this->assertStringContainsString('Riwayat Antrean', $workbook);
            $worksheet = $archive->getFromName('xl/worksheets/sheet1.xml');
            $this->assertNotFalse($worksheet);
            $this->assertNotFalse(simplexml_load_string($worksheet));
            $this->assertStringContainsString('Museum &amp; Sejarah', $worksheet);
            $this->assertStringContainsString('Jumlah Pengunjung', $worksheet);
            $this->assertStringContainsString('>12<', $worksheet);
            $this->assertStringContainsString('17:42 WIB', $worksheet);
        } finally {
            $archive->close();
            unlink($path);
        }
    }

    public function test_monitor_admin_and_kiosk_pages_render(): void
    {
        $this->get(route('queue.index'))->assertOk();
        $this->get(route('queue.admin'))->assertOk();
        $this->get(route('queue.kiosk'))->assertOk();
        $this->get(route('queue.history'))->assertOk();
    }

    public function test_history_shows_all_records_by_default(): void
    {
        $oldQueue = Queue::create([
            'queue_number' => 'A-001',
            'visitor_name' => 'Pengunjung Lama',
        ]);
        $oldQueue->created_at = Carbon::now('Asia/Jakarta')->subDays(31)->utc();
        $oldQueue->save();
        Queue::create([
            'queue_number' => 'A-002',
            'visitor_name' => 'Pengunjung Baru',
        ]);

        $this->get(route('queue.history'))
            ->assertOk()
            ->assertSee('A-002')
            ->assertSee('A-001')
            ->assertSee('Semua waktu')
            ->assertSee('Cek data per bulan');
    }

    public function test_history_can_be_filtered_to_a_calendar_month(): void
    {
        $novemberQueue = Queue::create([
            'queue_number' => 'A-001',
            'visitor_name' => 'Pengunjung November',
        ]);
        $novemberQueue->created_at = Carbon::create(2026, 11, 18, 12, 0, 0, 'Asia/Jakarta')->utc();
        $novemberQueue->save();

        $decemberQueue = Queue::create([
            'queue_number' => 'A-002',
            'visitor_name' => 'Pengunjung Desember',
        ]);
        $decemberQueue->created_at = Carbon::create(2026, 12, 18, 12, 0, 0, 'Asia/Jakarta')->utc();
        $decemberQueue->save();

        $this->get(route('queue.history', ['month' => '2026-11']))
            ->assertOk()
            ->assertSee('A-001')
            ->assertSee('Bulan 2026-11')
            ->assertDontSee('A-002');
    }

    public function test_opening_admin_does_not_delete_old_queue_records(): void
    {
        $oldQueue = Queue::create([
            'queue_number' => 'A-001',
            'visitor_name' => 'Antrean Lama',
            'status' => 'waiting',
        ]);
        $oldQueue->created_at = Carbon::now('Asia/Jakarta')->subDays(31)->utc();
        $oldQueue->save();

        $this->get(route('queue.admin'))->assertOk();

        $this->assertDatabaseHas('queues', [
            'id' => $oldQueue->id,
            'queue_number' => 'A-001',
        ]);
    }
}
