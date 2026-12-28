<?php

namespace Tests\Feature;

use App\Models\MovieTitle;
use App\Models\Queue;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MovieTitleManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['username' => 'operator']));
    }

    public function test_admin_can_manage_film_titles_shown_on_the_registration_form(): void
    {
        $this->get(route('queue.film-titles.index'))
            ->assertOk()
            ->assertSee('Judul Film Dokumenter')
            ->assertSee('Eksplorasi Gunung Merapi');

        $this->post(route('queue.film-titles.store'), [
            'title' => 'Film Baru',
        ])->assertRedirect(route('queue.film-titles.index'));

        $filmTitle = MovieTitle::where('title', 'Film Baru')->firstOrFail();
        $queue = Queue::create([
            'queue_number' => 'A-001',
            'movie_title' => 'Film Baru',
        ]);

        $this->patch(route('queue.film-titles.update', $filmTitle), [
            'title' => 'Film Diperbarui',
        ])->assertRedirect(route('queue.film-titles.index'));

        $this->assertDatabaseHas('queues', [
            'id' => $queue->id,
            'movie_title' => 'Film Baru',
        ]);
        $this->get(route('queue.kiosk'))
            ->assertOk()
            ->assertSee('value="Film Diperbarui"', false)
            ->assertDontSee('Film Baru');

        $filmTitle->refresh();
        $this->patch(route('queue.film-titles.toggle', $filmTitle))
            ->assertRedirect(route('queue.film-titles.index'));

        $this->get(route('queue.kiosk'))
            ->assertOk()
            ->assertDontSee('Film Diperbarui');
    }

    public function test_registration_rejects_a_film_title_that_is_not_active(): void
    {
        $filmTitle = MovieTitle::where('title', 'Eksplorasi Gunung Merapi')->firstOrFail();
        $filmTitle->update(['is_active' => false]);

        $this->post(route('queue.store'), [
            'visitor_type' => 'individual',
            'visitor_count' => 1,
            'movie_title' => $filmTitle->title,
            'session_hour' => '08',
            'session_minute' => '05',
        ])->assertSessionHasErrors('movie_title');

        $this->assertDatabaseCount('queues', 0);
    }

    public function test_admin_cannot_deactivate_the_last_active_film_title(): void
    {
        $filmTitles = MovieTitle::query()->orderBy('id')->get();
        foreach ($filmTitles->take(2) as $filmTitle) {
            $this->patch(route('queue.film-titles.toggle', $filmTitle))
                ->assertRedirect(route('queue.film-titles.index'));
        }

        $lastActiveTitle = MovieTitle::where('is_active', true)->firstOrFail();
        $this->from(route('queue.film-titles.index'))
            ->patch(route('queue.film-titles.toggle', $lastActiveTitle))
            ->assertRedirect(route('queue.film-titles.index'))
            ->assertSessionHasErrors('film_title');

        $this->assertDatabaseHas('movie_titles', [
            'id' => $lastActiveTitle->id,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_delete_one_film_title(): void
    {
        $filmTitle = MovieTitle::create([
            'title' => 'Film yang Akan Dihapus',
            'is_active' => false,
        ]);

        $this->delete(route('queue.film-titles.destroy', $filmTitle))
            ->assertRedirect(route('queue.film-titles.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('movie_titles', ['id' => $filmTitle->id]);
    }

    public function test_admin_cannot_delete_the_last_active_film_title(): void
    {
        $filmTitles = MovieTitle::query()->orderBy('id')->get();
        foreach ($filmTitles->take(2) as $filmTitle) {
            $this->patch(route('queue.film-titles.toggle', $filmTitle));
        }

        $lastActiveTitle = MovieTitle::where('is_active', true)->firstOrFail();

        $this->from(route('queue.film-titles.index'))
            ->delete(route('queue.film-titles.destroy', $lastActiveTitle))
            ->assertRedirect(route('queue.film-titles.index'))
            ->assertSessionHasErrors('film_title');

        $this->assertDatabaseHas('movie_titles', [
            'id' => $lastActiveTitle->id,
        ]);
    }
}
