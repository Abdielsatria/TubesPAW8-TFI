<?php

namespace Tests\Feature;

use App\Models\TicketOffer;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TicketOfferManagementTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_index_displays_saved_offers_and_create_form_link(): void
    {
        $offer = TicketOffer::factory()->create([
            'title' => 'Tiket Keluarga',
            'subtitle' => 'PAKET KELUARGA',
        ]);

        $response = $this->get(route('admin.tiket-promo'));

        $response
            ->assertOk()
            ->assertSee('Tiket Keluarga')
            ->assertSee('href="'.route('admin.tiket-promo.create').'"', false)
            ->assertSee('href="'.route('admin.tiket-promo.edit', $offer).'"', false)
            ->assertSee('action="'.route('admin.tiket-promo.destroy', $offer).'"', false);
    }

    public function test_create_form_displays_ticket_offer_fields(): void
    {
        $response = $this->get(route('admin.tiket-promo.create'));

        $response
            ->assertOk()
            ->assertSee('Tambah Paket Tiket &amp; Promo', false)
            ->assertSee('Foto Banner Paket')
            ->assertSee('Nama Tampilan Paket / Judul Promo')
            ->assertSee('Batas Berlaku Promo (Opsional)')
            ->assertSee('name="details"', false)
            ->assertSee('name="_token"', false);
    }

    public function test_store_saves_offer_and_uploaded_banner_for_public_promo_page(): void
    {
        Storage::fake('public');

        $response = $this->post(route('admin.tiket-promo.store'), $this->validOfferInput());

        $response
            ->assertRedirect(route('admin.tiket-promo'))
            ->assertSessionHas('success', 'Paket tiket atau promo berhasil ditambahkan.');

        $offer = TicketOffer::query()->where('title', 'Paket Keluarga')->firstOrFail();

        $this->assertModelExists($offer);
        $this->assertSame('Diskon khusus keluarga', $offer->price);
        Storage::disk('public')->assertExists($offer->image_path);
        $this->get(route('promo'))->assertSee('Paket Keluarga');
    }

    public function test_store_accepts_offers_without_a_unit_label(): void
    {
        Storage::fake('public');

        $this->post(route('admin.tiket-promo.store'), $this->validOfferInput([
            'unit' => '',
        ]))->assertRedirect(route('admin.tiket-promo'));

        $offer = TicketOffer::query()->where('title', 'Paket Keluarga')->firstOrFail();

        $this->assertSame('', $offer->unit);
    }

    public function test_update_replaces_uploaded_banner_and_updates_offer_details(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('ticket-offers/old.jpg', 'old banner');
        $offer = TicketOffer::factory()->create([
            'image_path' => 'ticket-offers/old.jpg',
        ]);

        $response = $this->put(route('admin.tiket-promo.update', $offer), $this->validOfferInput([
            'image' => UploadedFile::fake()->image('replacement.webp'),
            'title' => 'Paket Keluarga Hemat',
            'price' => 'Rp 80.000',
        ]));

        $response
            ->assertRedirect(route('admin.tiket-promo'))
            ->assertSessionHas('success', 'Paket tiket atau promo berhasil diperbarui.');

        $offer->refresh();

        $this->assertSame('Paket Keluarga Hemat', $offer->title);
        $this->assertSame('Rp 80.000', $offer->price);
        Storage::disk('public')->assertExists($offer->image_path);
        Storage::disk('public')->assertMissing('ticket-offers/old.jpg');
    }

    public function test_update_keeps_existing_banner_when_no_replacement_is_uploaded(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('ticket-offers/current.jpg', 'current banner');
        $offer = TicketOffer::factory()->create([
            'image_path' => 'ticket-offers/current.jpg',
        ]);
        $input = $this->validOfferInput();
        unset($input['image']);

        $this->put(route('admin.tiket-promo.update', $offer), $input)->assertRedirect(route('admin.tiket-promo'));

        $this->assertSame('ticket-offers/current.jpg', $offer->fresh()->image_path);
        Storage::disk('public')->assertExists('ticket-offers/current.jpg');
    }

    public function test_destroy_removes_offer_and_its_uploaded_banner(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('ticket-offers/to-delete.jpg', 'banner');
        $offer = TicketOffer::factory()->create([
            'image_path' => 'ticket-offers/to-delete.jpg',
        ]);

        $response = $this->delete(route('admin.tiket-promo.destroy', $offer));

        $response
            ->assertRedirect(route('admin.tiket-promo'))
            ->assertSessionHas('success', 'Paket tiket atau promo berhasil dihapus.');

        $this->assertModelMissing($offer);
        Storage::disk('public')->assertMissing('ticket-offers/to-delete.jpg');
    }

    public function test_store_rejects_unsupported_banner_formats(): void
    {
        $response = $this->post(route('admin.tiket-promo.store'), $this->validOfferInput([
            'image' => UploadedFile::fake()->create('banner.gif', 1, 'image/gif'),
        ]));

        $response->assertSessionHasErrors('image');
    }

    /**
     * @return array<string, mixed>
     */
    private function validOfferInput(array $overrides = []): array
    {
        return array_merge([
            'image' => UploadedFile::fake()->image('banner.jpg'),
            'title' => 'Paket Keluarga',
            'subtitle' => 'KHUSUS KELUARGA',
            'price' => 'Diskon khusus keluarga',
            'unit' => '/ paket',
            'expiry_date' => '2026-12-31',
            'details' => "Berlaku untuk keluarga\nReservasi melalui WhatsApp",
        ], $overrides);
    }
}
