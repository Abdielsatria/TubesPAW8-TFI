<?php

namespace Tests\Feature;

use App\Models\Attraction;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AttractionManagementTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_index_displays_saved_attractions_and_create_form_link(): void
    {
        $attraction = Attraction::factory()->create([
            'title' => 'Kolam Keluarga',
        ]);

        $response = $this->get(route('admin.wahana'));

        $response
            ->assertOk()
            ->assertSee('Kolam Keluarga')
            ->assertSee('href="'.route('admin.wahana.create').'"', false)
            ->assertSee('href="'.route('admin.wahana.edit', $attraction).'"', false)
            ->assertSee('action="'.route('admin.wahana.destroy', $attraction).'"', false);
    }

    public function test_create_form_displays_attraction_fields_and_tag_controls(): void
    {
        $response = $this->get(route('admin.wahana.create'));

        $response
            ->assertOk()
            ->assertSee('Tambah Wahana &amp; Fasilitas', false)
            ->assertSee('Foto Utama Wahana')
            ->assertSee('Judul Wahana')
            ->assertSee('Tagline Highlight')
            ->assertSee('data-add-tag', false)
            ->assertSee('Simpan Wahana');
    }

    public function test_store_saves_attraction_and_uploaded_photo_for_public_page(): void
    {
        Storage::fake('public');

        $response = $this->post(route('admin.wahana.store'), $this->validAttractionInput());

        $response
            ->assertRedirect(route('admin.wahana'))
            ->assertSessionHas('success', 'Wahana berhasil ditambahkan.');

        $attraction = Attraction::query()->where('title', 'Kolam Keluarga')->firstOrFail();

        $this->assertModelExists($attraction);
        $this->assertSame(['Air Segar', 'Area Keluarga'], $attraction->tags);
        Storage::disk('public')->assertExists($attraction->image_path);
        $this->get(route('wahana'))->assertSee('Kolam Keluarga');
    }

    public function test_update_saves_attraction_fields_and_keeps_existing_photo_when_omitted(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('attractions/current.webp', 'current image');
        $attraction = Attraction::factory()->create([
            'image_path' => 'attractions/current.webp',
        ]);
        $input = $this->validAttractionInput([
            'title' => 'Kolam Keluarga Baru',
            'tags' => ['Kolam Teduh', 'Air Bersih'],
        ]);
        unset($input['image']);

        $response = $this->put(route('admin.wahana.update', $attraction), $input);

        $response
            ->assertRedirect(route('admin.wahana'))
            ->assertSessionHas('success', 'Wahana berhasil diperbarui.');

        $attraction->refresh();

        $this->assertSame('Kolam Keluarga Baru', $attraction->title);
        $this->assertSame(['Kolam Teduh', 'Air Bersih'], $attraction->tags);
        $this->assertSame('attractions/current.webp', $attraction->image_path);
        Storage::disk('public')->assertExists('attractions/current.webp');
        $this->get(route('wahana'))->assertSee('Kolam Keluarga Baru');
    }

    public function test_destroy_removes_attraction_and_its_uploaded_photo(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('attractions/to-delete.webp', 'image');
        $attraction = Attraction::factory()->create([
            'image_path' => 'attractions/to-delete.webp',
        ]);

        $response = $this->delete(route('admin.wahana.destroy', $attraction));

        $response
            ->assertRedirect(route('admin.wahana'))
            ->assertSessionHas('success', 'Wahana berhasil dihapus.');

        $this->assertModelMissing($attraction);
        Storage::disk('public')->assertMissing('attractions/to-delete.webp');
    }

    public function test_store_rejects_attraction_photos_larger_than_1_2_megabytes(): void
    {
        $response = $this->post(route('admin.wahana.store'), $this->validAttractionInput([
            'image' => UploadedFile::fake()->image('attraction.jpg')->size(1230),
        ]));

        $response->assertSessionHasErrors('image');
    }

    public function test_store_requires_at_least_one_facility_tag(): void
    {
        $input = $this->validAttractionInput();
        unset($input['image'], $input['tags']);

        $response = $this->post(route('admin.wahana.store'), $input);

        $response->assertSessionHasErrors(['image', 'tags']);
        $this->assertDatabaseCount('attractions', 0);
    }

    /**
     * @return array<string, mixed>
     */
    private function validAttractionInput(array $overrides = []): array
    {
        return array_merge([
            'image' => UploadedFile::fake()->image('attraction.webp'),
            'title' => 'Kolam Keluarga',
            'tagline' => 'SEGAR DAN NYAMAN',
            'description' => 'Kolam yang nyaman untuk keluarga.',
            'tags' => ['Air Segar', 'Area Keluarga'],
        ], $overrides);
    }
}
