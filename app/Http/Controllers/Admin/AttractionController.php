<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attraction;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class AttractionController extends Controller
{
    public function index(): View
    {
        return view('admin.wahana', [
            'attractions' => Attraction::query()->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.wahana.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,webp', 'max:1229'],
            'title' => ['required', 'string', 'max:255'],
            'tagline' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:1000'],
            'tags' => ['required', 'array', 'min:1', 'max:12'],
            'tags.*' => ['required', 'string', 'max:50'],
        ], [
            'image.required' => 'Foto utama wahana wajib diunggah.',
        ]);

        $imagePath = $request->file('image')->store('attractions', 'public');

        if ($imagePath === false) {
            throw new RuntimeException('The attraction image could not be stored.');
        }

        Attraction::query()->create([
            'title' => $validated['title'],
            'tagline' => $validated['tagline'],
            'description' => $validated['description'],
            'tags' => array_values(array_map('trim', $validated['tags'])),
            'image_path' => $imagePath,
        ]);

        return redirect()->route('admin.wahana')->with('success', 'Wahana berhasil ditambahkan.');
    }

    public function edit(Attraction $attraction): View
    {
        return view('admin.wahana.edit', [
            'attraction' => $attraction,
        ]);
    }

    public function update(Request $request, Attraction $attraction): RedirectResponse
    {
        $validated = $request->validate([
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,webp', 'max:1229'],
            'title' => ['required', 'string', 'max:255'],
            'tagline' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:1000'],
            'tags' => ['required', 'array', 'min:1', 'max:12'],
            'tags.*' => ['required', 'string', 'max:50'],
        ]);

        $oldImagePath = $attraction->image_path;
        $imagePath = $oldImagePath;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('attractions', 'public');

            if ($imagePath === false) {
                throw new RuntimeException('The replacement attraction image could not be stored.');
            }
        }

        $attraction->update([
            'title' => $validated['title'],
            'tagline' => $validated['tagline'],
            'description' => $validated['description'],
            'tags' => array_values(array_map('trim', $validated['tags'])),
            'image_path' => $imagePath,
        ]);

        $this->deleteStoredImage($oldImagePath, $imagePath);

        return redirect()->route('admin.wahana')->with('success', 'Wahana berhasil diperbarui.');
    }

    public function destroy(Attraction $attraction): RedirectResponse
    {
        $imagePath = $attraction->image_path;
        $attraction->delete();
        $this->deleteStoredImage($imagePath);

        return redirect()->route('admin.wahana')->with('success', 'Wahana berhasil dihapus.');
    }

    private function deleteStoredImage(string $imagePath, ?string $replacementImagePath = null): void
    {
        if (
            $imagePath !== $replacementImagePath
            && str_starts_with($imagePath, 'attractions/')
            && Storage::disk('public')->exists($imagePath)
            && ! Storage::disk('public')->delete($imagePath)
        ) {
            throw new RuntimeException('The attraction image could not be deleted.');
        }
    }
}
