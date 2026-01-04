<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HistoryArticle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class HistoryArticleController extends Controller
{
    private function ensureDir(string $absoluteDir): void
    {
        if (!is_dir($absoluteDir)) {
            @mkdir($absoluteDir, 0777, true);
        }
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        if ($base === '') {
            $base = 'artikel';
        }

        $slug = $base;
        $i = 2;

        while (HistoryArticle::query()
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
        $articles = HistoryArticle::query()
            ->orderByDesc('created_at')
            ->get();

        $editId = $request->query('edit');
        $create = $request->boolean('create');

        $editing = null;
        if ($editId !== null) {
            $editing = HistoryArticle::query()->find($editId);
        }

        return view('admin.sejarah', [
            'articles' => $articles,
            'editing' => $editing,
            'creating' => $create,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author_name' => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,published'],
            'cover' => ['nullable', 'image', 'max:5120'],
        ]);

        $coverPath = null;
        if ($request->hasFile('cover')) {
            $dir = public_path('uploads/sejarah');
            $this->ensureDir($dir);
            $file = $request->file('cover');
            $filename = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $coverPath = 'uploads/sejarah/' . $filename;
        }

        $status = $validated['status'];
        $publishedAt = $status === 'published' ? Carbon::now() : null;

        HistoryArticle::query()->create([
            'title' => $validated['title'],
            'slug' => $this->uniqueSlug($validated['title']),
            'author_name' => $validated['author_name'] ?? null,
            'cover_path' => $coverPath,
            'content' => $validated['content'] ?? null,
            'status' => $status,
            'published_at' => $publishedAt,
        ]);

        return redirect('/admin/sejarah');
    }

    public function update(Request $request, HistoryArticle $article): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author_name' => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,published'],
            'cover' => ['nullable', 'image', 'max:5120'],
        ]);

        if ($request->hasFile('cover')) {
            $dir = public_path('uploads/sejarah');
            $this->ensureDir($dir);
            $file = $request->file('cover');
            $filename = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);

            if ($article->cover_path && is_file(public_path($article->cover_path))) {
                @unlink(public_path($article->cover_path));
            }

            $article->cover_path = 'uploads/sejarah/' . $filename;
        }

        $article->title = $validated['title'];
        $article->slug = $this->uniqueSlug($validated['title'], $article->id);
        $article->author_name = $validated['author_name'] ?? null;
        $article->content = $validated['content'] ?? null;
        $article->status = $validated['status'];

        if ($article->status === 'published') {
            $article->published_at = $article->published_at ?? Carbon::now();
        } else {
            $article->published_at = null;
        }

        $article->save();

        return redirect('/admin/sejarah');
    }

    public function destroy(HistoryArticle $article): RedirectResponse
    {
        if ($article->cover_path && is_file(public_path($article->cover_path))) {
            @unlink(public_path($article->cover_path));
        }

        $article->delete();

        return redirect('/admin/sejarah');
    }
}
