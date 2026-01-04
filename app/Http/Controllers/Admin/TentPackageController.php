<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TentPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TentPackageController extends Controller
{
    private function ensureDir(string $absoluteDir): void
    {
        if (!is_dir($absoluteDir)) {
            @mkdir($absoluteDir, 0777, true);
        }
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        if ($base === '') {
            $base = 'paket';
        }

        $slug = $base;
        $i = 2;

        while (TentPackage::query()
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = $base . '-' . $i;
            $i++;
        }

        return $slug;
    }

    public function index(Request $request)
    {
        $packages = TentPackage::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $editId = $request->query('edit');
        $create = $request->boolean('create');

        $editing = null;
        if ($editId !== null) {
            $editing = TentPackage::query()->find($editId);
        }

        return view('admin.tenda', [
            'packages' => $packages,
            'editing' => $editing,
            'creating' => $create,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'unit' => ['required', 'string', 'max:30'],
            'facilities' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'is_active' => ['nullable'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $dir = public_path('uploads/tenda');
            $this->ensureDir($dir);
            $file = $request->file('image');
            $filename = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $imagePath = 'uploads/tenda/' . $filename;
        }

        TentPackage::query()->create([
            'name' => $validated['name'],
            'slug' => $this->uniqueSlug($validated['name']),
            'price' => (int) $validated['price'],
            'unit' => $validated['unit'],
            'facilities' => $validated['facilities'] ?? null,
            'image_path' => $imagePath,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect('/admin/tenda');
    }

    public function update(Request $request, TentPackage $package): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'unit' => ['required', 'string', 'max:30'],
            'facilities' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'is_active' => ['nullable'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        if ($request->hasFile('image')) {
            $dir = public_path('uploads/tenda');
            $this->ensureDir($dir);
            $file = $request->file('image');
            $filename = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);

            if ($package->image_path && is_file(public_path($package->image_path))) {
                @unlink(public_path($package->image_path));
            }

            $package->image_path = 'uploads/tenda/' . $filename;
        }

        $package->name = $validated['name'];
        $package->slug = $this->uniqueSlug($validated['name'], $package->id);
        $package->price = (int) $validated['price'];
        $package->unit = $validated['unit'];
        $package->facilities = $validated['facilities'] ?? null;
        $package->sort_order = (int) ($validated['sort_order'] ?? 0);
        $package->is_active = $request->boolean('is_active');
        $package->save();

        return redirect('/admin/tenda');
    }

    public function destroy(TentPackage $package): RedirectResponse
    {
        if ($package->image_path && is_file(public_path($package->image_path))) {
            @unlink(public_path($package->image_path));
        }

        $package->delete();

        return redirect('/admin/tenda');
    }
}
