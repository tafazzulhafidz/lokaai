<?php

namespace Tests\Feature;

use App\Models\Contribution;
use App\Models\CulturalEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContributionPhotoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('culture_media');
        config(['services.cultural_media.driver' => 'local', 'services.cultural_media.disk' => 'culture_media']);
    }

    public function test_a_contribution_photo_is_private_until_moderation_and_published_with_the_culture(): void
    {
        $member = User::factory()->create();
        $photo = UploadedFile::fake()->image('kegiatan.webp', 640, 480);

        $this->actingAs($member)->post(route('dashboard.contribute.submit'), [
            'title' => 'Tradisi Contoh Nusantara',
            'category' => 'Tradisi',
            'region' => 'Contoh Kota',
            'province' => 'Bali',
            'description' => str_repeat('Keterangan tradisi untuk pengujian kontribusi budaya. ', 2),
            'meaning' => 'Dibagikan sebagai contoh pengujian.',
            'source_name' => 'Dokumentasi komunitas',
            'source_url' => 'https://example.org/budaya',
            'image' => $photo,
            'image_caption' => 'Dokumentasi milik kontributor',
            'consent' => '1',
        ])->assertSessionHasNoErrors();

        $contribution = Contribution::firstOrFail();
        $this->assertSame('pending', $contribution->status);
        Storage::disk('culture_media')->assertExists($contribution->image_path);
        $this->get(route('dashboard.media.contribution', $contribution))->assertOk();

        $otherUser = User::factory()->create();
        $this->actingAs($otherUser)->get(route('dashboard.media.contribution', $contribution))->assertForbidden();

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->patch(route('admin.review', $contribution), [
            'status' => 'approved',
        ])->assertSessionHasNoErrors();

        $published = CulturalEntry::where('contribution_id', $contribution->id)->firstOrFail();
        $this->assertNotNull($published->published_at);
        $this->assertSame($contribution->image_path, $published->image_path);
        $this->actingAs($otherUser)->get(route('dashboard.media.contribution', $contribution->fresh()))->assertOk();
        $this->actingAs($otherUser)->get(route('dashboard.detail', $published->slug))->assertOk()->assertSee('Dokumentasi milik kontributor');
    }

    public function test_invalid_photo_upload_is_rejected(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->from(route('dashboard.contribute'))->post(route('dashboard.contribute.submit'), [
            'title' => 'Kisah Contoh',
            'category' => 'Cerita Rakyat',
            'region' => 'Contoh Kota',
            'province' => 'Bali',
            'description' => str_repeat('Keterangan cerita untuk pengujian kontribusi budaya. ', 2),
            'consent' => '1',
            'image' => UploadedFile::fake()->create('catatan.txt', 20, 'text/plain'),
        ])->assertRedirect(route('dashboard.contribute'))->assertSessionHasErrors('image');

        $this->assertSame(0, Contribution::count());
    }
}
