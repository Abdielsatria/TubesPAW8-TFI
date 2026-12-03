<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryPhoto;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class GalleryPhotoController extends Controller
{
    public function index(): View
    {
        return view('admin.galeri.index', [
            'galleries' => GalleryPhoto::query()
                ->orderBy('position')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.galeri.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $imagePath = $request->file('image')->store('gallery', 'public');

        if ($imagePath === false) {
            throw new RuntimeException('The gallery image could not be stored.');
        }

        GalleryPhoto::query()->create([
            'title' => $validated['title'],
            'caption' => $validated['description'] ?? null,
            'image_path' => $imagePath,
            'position' => (int) GalleryPhoto::query()->max('position') + 1,
        ]);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil diunggah.');
    }

    public function edit(GalleryPhoto $galleryPhoto): View
    {
        return view('admin.galeri.edit', [
            'gallery' => $galleryPhoto,
        ]);
    }

    public function update(Request $request, GalleryPhoto $galleryPhoto): RedirectResponse
    {
        $validated = $request->validate([
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $oldImagePath = $galleryPhoto->image_path;
        $imagePath = $oldImagePath;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('gallery', 'public');

            if ($imagePath === false) {
                throw new RuntimeException('The replacement gallery image could not be stored.');
            }
        }

        $galleryPhoto->update([
            'title' => $validated['title'],
            'caption' => $validated['description'] ?? null,
            'image_path' => $imagePath,
        ]);

        if ($imagePath !== $oldImagePath && Storage::disk('public')->exists($oldImagePath)) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil diperbarui.');
    }
}
