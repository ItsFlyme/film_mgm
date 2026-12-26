<?php

namespace Tests\Feature;

use App\Models\MuseumAd;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MuseumAdTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['username' => 'operator']));
    }

    public function test_admin_can_add_an_image_ad_for_the_monitor(): void
    {
        Storage::fake('public');

        $this->post(route('queue.ads.store'), [
            'title' => 'Pameran Sejarah',
            'description' => 'Kunjungi pameran museum.',
            'image' => UploadedFile::fake()->image('pameran.jpeg'),
            'duration_seconds' => 12,
            'is_active' => '1',
        ])->assertRedirect(route('queue.ads.manage'))
            ->assertSessionHas('success');

        $ad = MuseumAd::firstOrFail();
        $this->assertSame('Pameran Sejarah', $ad->title);
        $this->assertSame(12, $ad->duration_seconds);
        $this->assertTrue($ad->is_active);
        $this->assertSame('database', $ad->image_path);
        $this->assertNotEmpty($ad->image_data);
        $this->assertSame('image/jpeg', $ad->image_mime);
        Storage::disk('public')->assertMissing($ad->image_path);

        $this->get(route('queue.ads.image', $ad))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertContent(base64_decode($ad->image_data, true));
    }

    public function test_ad_uploads_use_the_configured_storage_disk(): void
    {
        Storage::fake('s3');
        config(['filesystems.ads_disk' => 's3']);

        $this->post(route('queue.ads.store'), [
            'title' => 'Pameran Sejarah',
            'image' => UploadedFile::fake()->image('pameran.jpeg'),
            'duration_seconds' => 12,
        ])->assertRedirect(route('queue.ads.manage'));

        $ad = MuseumAd::firstOrFail();
        Storage::disk('s3')->assertExists($ad->image_path);
        Storage::disk('public')->assertMissing($ad->image_path);
        $this->assertNull($ad->image_data);
    }

    public function test_database_backed_ad_upload_rejects_images_over_two_megabytes(): void
    {
        $this->post(route('queue.ads.store'), [
            'title' => 'Gambar terlalu besar',
            'image' => UploadedFile::fake()->image('oversized.jpg')->size(2049),
            'duration_seconds' => 12,
        ])->assertSessionHasErrors('image');

        $this->assertDatabaseCount('museum_ads', 0);
    }

    public function test_monitor_ads_feed_returns_only_active_ads_in_display_order(): void
    {
        MuseumAd::create([
            'title' => 'Kedua',
            'image_path' => 'museum-ads/second.jpg',
            'sort_order' => 2,
            'is_active' => true,
        ]);
        MuseumAd::create([
            'title' => 'Pertama',
            'image_path' => 'museum-ads/first.jpg',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        MuseumAd::create([
            'title' => 'Nonaktif',
            'image_path' => 'museum-ads/inactive.jpg',
            'sort_order' => 0,
            'is_active' => false,
        ]);

        $this->getJson(route('queue.ads.data'))
            ->assertOk()
            ->assertJsonCount(2, 'ads')
            ->assertJsonPath('ads.0.title', 'Pertama')
            ->assertJsonPath('ads.1.title', 'Kedua')
            ->assertJsonPath('ads.0.image_url', Storage::disk('public')->url('museum-ads/first.jpg'));
    }

    public function test_promotion_editor_has_its_own_management_page(): void
    {
        $this->get(route('queue.ads.manage'))
            ->assertOk()
            ->assertSee('Editor slide promosi TV')
            ->assertSee('action="'.route('queue.ads.store').'"', false);

        $this->get(route('queue.admin'))
            ->assertOk()
            ->assertDontSee('Kelola carousel promosi');
    }

    public function test_admin_can_toggle_an_ad_and_delete_its_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('museum-ads/slide.jpg', 'image contents');

        $ad = MuseumAd::create([
            'title' => 'Pameran Museum',
            'image_path' => 'museum-ads/slide.jpg',
            'is_active' => true,
        ]);

        $this->patch(route('queue.ads.toggle', $ad))
            ->assertRedirect(route('queue.ads.manage'));
        $this->assertDatabaseHas('museum_ads', ['id' => $ad->id, 'is_active' => false]);

        $this->delete(route('queue.ads.destroy', $ad))
            ->assertRedirect(route('queue.ads.manage'));
        $this->assertDatabaseMissing('museum_ads', ['id' => $ad->id]);
        Storage::disk('public')->assertMissing('museum-ads/slide.jpg');
    }
}
