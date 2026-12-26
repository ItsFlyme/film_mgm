<?php

namespace Tests\Feature;

use App\Models\Queue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class QueueMonitorTest extends TestCase
{
    use RefreshDatabase;

    public function test_monitor_data_returns_active_call_and_waiting_queues(): void
    {
        Queue::create([
            'queue_number' => 'A-001',
            'visitor_type' => 'individual',
            'visitor_count' => 1,
            'status' => 'called',
            'session_time' => '23:45 WIB',
        ]);
        Queue::create([
            'queue_number' => 'A-002',
            'visitor_type' => 'group',
            'institution_name' => 'SMP Negeri 1',
            'visitor_count' => 25,
            'status' => 'waiting',
            'session_time' => '10:17 WIB',
        ]);

        $response = $this->getJson(route('queue.data'));

        $response->assertOk()
            ->assertJsonPath('currentQueue.queue_number', 'A-001')
            ->assertJsonPath('currentQueue.visitor_type', 'individual')
            ->assertJsonPath('currentQueue.visitor_count', 1)
            ->assertJsonPath('currentQueue.session_time', '23:45 WIB')
            ->assertJsonCount(1, 'waitingQueues')
            ->assertJsonPath('waitingQueues.0.queue_number', 'A-002')
            ->assertJsonPath('waitingQueues.0.institution_name', 'SMP Negeri 1')
            ->assertJsonPath('waitingQueues.0.visitor_count', 25)
            ->assertJsonPath('waitingQueues.0.session_time', '10:17 WIB')
            ->assertJsonPath('sessionTimes', ['10:17 WIB', '23:45 WIB'])
            ->assertJsonMissingPath('stats')
            ->assertJsonMissingPath('queues');

        $this->get(route('queue.index'))
            ->assertOk()
            ->assertDontSee('Informasi Antrean &amp; Agenda Teater')
            ->assertSee('Daftar Antrean Film Dokumenter')
            ->assertSee('Instansi/Umum')
            ->assertSee('Umum')
            ->assertSee('SMP Negeri 1')
            ->assertSee('Jumlah')
            ->assertSee('Jam pemutaran')
            ->assertDontSee('No. antrean')
            ->assertDontSee('Kategori')
            ->assertDontSee('Waktu daftar')
            ->assertSee('class="monitor-queue-table-row is-called"', false)
            ->assertSee('class="monitor-queue-table-row is-waiting"', false);
    }

    public function test_monitor_page_hides_registered_sessions_from_the_promotions_card(): void
    {
        Queue::create([
            'queue_number' => 'A-001',
            'session_time' => '17:42 WIB',
            'status' => 'waiting',
        ]);

        $this->get(route('queue.index'))
            ->assertOk()
            ->assertSee('17:42 WIB')
            ->assertDontSee('daily-sessions')
            ->assertDontSee('Sesi terdaftar')
            ->assertDontSee('<time>13:00</time>', false);
    }

    public function test_tv_monitor_advances_to_the_next_queue_after_thirty_minutes(): void
    {
        $currentQueue = Queue::create([
            'queue_number' => 'A-001',
            'status' => 'called',
            'called_at' => Carbon::now('UTC')->subMinutes(31),
        ]);
        Queue::create([
            'queue_number' => 'A-002',
            'status' => 'waiting',
        ]);

        $this->getJson(route('queue.data'))
            ->assertOk()
            ->assertJsonPath('currentQueue.queue_number', 'A-002')
            ->assertJsonCount(0, 'waitingQueues');

        $this->assertDatabaseHas('queues', [
            'id' => $currentQueue->id,
            'status' => 'completed',
        ]);
        $this->assertDatabaseHas('queues', [
            'queue_number' => 'A-002',
            'status' => 'called',
        ]);
    }

    public function test_tv_monitor_keeps_the_current_queue_before_the_thirty_minute_limit(): void
    {
        Queue::create([
            'queue_number' => 'A-001',
            'status' => 'called',
            'called_at' => Carbon::now('UTC')->subMinutes(29),
        ]);
        Queue::create([
            'queue_number' => 'A-002',
            'status' => 'waiting',
        ]);

        $this->getJson(route('queue.data'))
            ->assertOk()
            ->assertJsonPath('currentQueue.queue_number', 'A-001')
            ->assertJsonPath('waitingQueues.0.queue_number', 'A-002');
    }

    public function test_tv_page_polls_fresh_queue_data_automatically(): void
    {
        $this->get(route('queue.index'))
            ->assertOk()
            ->assertSee("cache: 'no-store'", false)
            ->assertSee('updateMonitorData().catch((error) => console.error(error)), 2000)', false);
    }
}
