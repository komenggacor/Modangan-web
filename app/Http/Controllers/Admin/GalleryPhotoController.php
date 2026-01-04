<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryPhoto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GalleryPhotoController extends Controller
{
    private function ensureDir(string $absoluteDir): void
    {
        if (!is_dir($absoluteDir)) {
            @mkdir($absoluteDir, 0777, true);
        }
    }

    public function index()
    {
        $photos = GalleryPhoto::query()
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->get();

        return view('admin.galeri', [
            'photos' => $photos,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'photo' => ['required', 'image', 'max:5120'],
        ]);

        $dir = public_path('uploads/galeri');
        $this->ensureDir($dir);

        $file = $validated['photo'];
        $filename = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        GalleryPhoto::query()->create([
            'path' => 'uploads/galeri/' . $filename,
            'caption' => null,
            'alt_text' => null,
            'sort_order' => 0,
            'is_active' => true,
        ]);

        return redirect('/admin/galeri');
    }

    public function destroy(GalleryPhoto $photo): RedirectResponse
    {
        if ($photo->path && is_file(public_path($photo->path))) {
            @unlink(public_path($photo->path));
        }

        $photo->delete();

        return redirect('/admin/galeri');
    }
}
