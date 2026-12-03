<?php

namespace Tests\Feature;

use App\Models\GalleryPhoto;
use Database\Seeders\GalleryPhotoSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminGalleryPageTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_gallery_index_displays_eight_slots_and_active_gallery_navigation(): void
    {
        $this->seed(GalleryPhotoSeeder::class);

        $response = $this->get(route('admin.galeri.index'));

        $response
            ->assertOk()
            ->assertSee('Kelola Galeri Foto Resort')
            ->assertSee('Atur foto suasana, urutan tampilan grid, dan deskripsi foto untuk pengunjung beranda web The Forest Island Purwokerto.')
            ->assertSee('<span data-gallery-count>8</span> foto suasana resort aktif &amp; tampil di beranda website', false)
            ->assertSee('Seluruh foto akan otomatis tampil pada grid galeri pengunjung')
            ->assertSee('href="'.route('galeri').'"', false)
            ->assertSee('href="'.route('admin.galeri.create').'"', false)
            ->assertSee('aria-current="page"', false)
            ->assertSee('Slot 01 &bull; Posisi 1', false)
            ->assertSee('Taman Dinosaurus')
            ->assertSee('Parkiran Luas &amp; Lega', false)
            ->assertDontSee('Kategori Foto')
            ->assertDontSee('>Outdoor</span>', false);

        $this->assertSame(8, substr_count($response->getContent(), '<article data-gallery-card'));
    }

    public function test_gallery_create_page_displays_upload_form_and_active_navigation(): void
    {
        $response = $this->get(route('admin.galeri.create'));

        $response
            ->assertOk()
            ->assertSee('Unggah Foto Baru')
            ->assertSee('Kembali ke Galeri Foto')
            ->assertSee('Tarik &amp; lepas foto ke sini atau klik untuk memilih file', false)
            ->assertSee('Format yang didukung: JPG, PNG, atau WEBP (Maks. 5MB)')
            ->assertSee('name="_token"', false)
            ->assertSee('action="'.route('admin.galeri.store').'"', false)
            ->assertSee('Simpan &amp; Unggah Foto', false)
            ->assertDontSee('Kategori Foto')
            ->assertSee('aria-current="page"', false);
    }

    public function test_gallery_edit_page_prefills_the_selected_photo_and_uses_put_method(): void
    {
        $galleryPhoto = GalleryPhoto::factory()->create([
            'title' => 'Outdoor Luas',
            'caption' => 'Sejuk dan Alami',
            'position' => 1,
        ]);

        $response = $this->get(route('admin.galeri.edit', $galleryPhoto));

        $response
            ->assertOk()
            ->assertSee('Edit Foto')
            ->assertSee('Ganti Foto (Opsional)')
            ->assertSee('name="_method" value="PUT"', false)
            ->assertSee('action="'.route('admin.galeri.update', $galleryPhoto).'"', false)
            ->assertSee('value="Outdoor Luas"', false)
            ->assertDontSee('Kategori Foto')
            ->assertSee('aria-current="page"', false);
    }

    public function test_gallery_store_persists_uploaded_photo_for_admin_and_public_galleries(): void
    {
        Storage::fake('public');

        $response = $this->post(route('admin.galeri.store'), [
            'image' => UploadedFile::fake()->image('resort.jpg'),
            'title' => 'Area Resort',
            'description' => 'Suasana hijau dan sejuk.',
        ]);

        $response
            ->assertRedirect(route('admin.galeri.index'))
            ->assertSessionHas('success', 'Foto galeri berhasil diunggah.');

        $galleryPhoto = GalleryPhoto::query()->where('title', 'Area Resort')->firstOrFail();

        Storage::disk('public')->assertExists($galleryPhoto->image_path);
        $this->get(route('admin.galeri.index'))->assertSee('Area Resort');
        $this->get(route('galeri'))
            ->assertSee('Area Resort')
            ->assertSee($galleryPhoto->imageUrl(), false);
    }

    public function test_gallery_store_rejects_unsupported_image_formats(): void
    {
        $response = $this->post(route('admin.galeri.store'), [
            'image' => UploadedFile::fake()->create('resort.gif', 1, 'image/gif'),
            'title' => 'Area Resort',
        ]);

        $response->assertSessionHasErrors('image');
    }

    public function test_gallery_store_rejects_images_larger_than_five_megabytes(): void
    {
        $response = $this->post(route('admin.galeri.store'), [
            'image' => UploadedFile::fake()->image('resort.jpg')->size(5121),
            'title' => 'Area Resort',
        ]);

        $response->assertSessionHasErrors('image');
    }

    public function test_gallery_update_redirects_to_index_with_success_message(): void
    {
        Storage::fake('public');

        $previousImagePath = 'gallery/previous.jpg';
        Storage::disk('public')->put($previousImagePath, 'old photo');
        $galleryPhoto = GalleryPhoto::factory()->create([
            'image_path' => $previousImagePath,
            'position' => 1,
        ]);

        $response = $this->put(route('admin.galeri.update', $galleryPhoto), [
            'image' => UploadedFile::fake()->image('replacement.jpg'),
            'title' => 'Area Resort Diperbarui',
            'description' => 'Suasana hijau dan sejuk.',
        ]);

        $response
            ->assertRedirect(route('admin.galeri.index'))
            ->assertSessionHas('success', 'Foto galeri berhasil diperbarui.');

        $galleryPhoto->refresh();

        $this->assertSame('Area Resort Diperbarui', $galleryPhoto->title);
        $this->assertSame('Suasana hijau dan sejuk.', $galleryPhoto->caption);
        Storage::disk('public')->assertExists($galleryPhoto->image_path);
        Storage::disk('public')->assertMissing($previousImagePath);
    }
}
