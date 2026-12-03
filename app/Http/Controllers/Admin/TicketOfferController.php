<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TicketOffer;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class TicketOfferController extends Controller
{
    public function index(): View
    {
        return view('admin.tiket-promo', [
            'offers' => TicketOffer::query()->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.tiket-promo.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['required', 'string', 'max:150'],
            'price' => ['required', 'string', 'max:120'],
            'unit' => ['nullable', 'string', 'max:80'],
            'expiry_date' => ['nullable', 'date'],
            'details' => ['required', 'string', 'max:2000'],
        ], [
            'image.required' => 'Foto banner paket wajib diunggah.',
        ]);

        $imagePath = $request->file('image')->store('ticket-offers', 'public');

        if ($imagePath === false) {
            throw new RuntimeException('The ticket offer banner could not be stored.');
        }

        TicketOffer::query()->create([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'],
            'price' => $validated['price'],
            'unit' => $validated['unit'] ?? '',
            'expiry_date' => $validated['expiry_date'] ?? null,
            'details' => $validated['details'],
            'image_path' => $imagePath,
        ]);

        return redirect()->route('admin.tiket-promo')->with('success', 'Paket tiket atau promo berhasil ditambahkan.');
    }

    public function edit(TicketOffer $ticketOffer): View
    {
        return view('admin.tiket-promo.edit', [
            'offer' => $ticketOffer,
        ]);
    }

    public function update(Request $request, TicketOffer $ticketOffer): RedirectResponse
    {
        $validated = $request->validate([
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['required', 'string', 'max:150'],
            'price' => ['required', 'string', 'max:120'],
            'unit' => ['nullable', 'string', 'max:80'],
            'expiry_date' => ['nullable', 'date'],
            'details' => ['required', 'string', 'max:2000'],
        ]);

        $oldImagePath = $ticketOffer->image_path;
        $imagePath = $oldImagePath;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('ticket-offers', 'public');

            if ($imagePath === false) {
                throw new RuntimeException('The replacement ticket offer banner could not be stored.');
            }
        }

        $ticketOffer->update([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'],
            'price' => $validated['price'],
            'unit' => $validated['unit'] ?? '',
            'expiry_date' => $validated['expiry_date'] ?? null,
            'details' => $validated['details'],
            'image_path' => $imagePath,
        ]);

        $this->deleteStoredImage($oldImagePath, $imagePath);

        return redirect()->route('admin.tiket-promo')->with('success', 'Paket tiket atau promo berhasil diperbarui.');
    }

    public function destroy(TicketOffer $ticketOffer): RedirectResponse
    {
        $imagePath = $ticketOffer->image_path;
        $ticketOffer->delete();
        $this->deleteStoredImage($imagePath);

        return redirect()->route('admin.tiket-promo')->with('success', 'Paket tiket atau promo berhasil dihapus.');
    }

    private function deleteStoredImage(string $imagePath, ?string $replacementImagePath = null): void
    {
        if (
            $imagePath !== $replacementImagePath
            && str_starts_with($imagePath, 'ticket-offers/')
            && Storage::disk('public')->exists($imagePath)
            && ! Storage::disk('public')->delete($imagePath)
        ) {
            throw new RuntimeException('The ticket offer banner could not be deleted.');
        }
    }
}
