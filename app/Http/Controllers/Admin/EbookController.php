<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ebook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;

class EbookController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));

        $ebooks = Ebook::query()
            ->when($q !== '', fn ($qq) => $qq->where('title', 'like', "%{$q}%")
                ->orWhere('author', 'like', "%{$q}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Admin/Ebooks/Index', [
            'filters' => ['q' => $q],
            'ebooks' => $ebooks,
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Ebooks/Create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'author' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|string|size:3',
            'status' => 'required|in:draft,published',
            'cover' => 'nullable|image|max:4096',
            'preview' => 'nullable|file|mimes:pdf|max:10240',
            'file' => 'required|file|mimes:pdf|max:51200',
        ]);

        $slugInput = $data['slug'] ?? null;
        $slug = $slugInput ? Str::slug($slugInput) : Str::slug($data['title']);
        // ensure unique slug
        $base = $slug;
        $i = 2;
        while (Ebook::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        $coverPath = $request->file('cover')
            ? $request->file('cover')->store('covers', 'public')
            : null;

        $previewPath = $request->file('preview')
            ? $request->file('preview')->store('previews', 'public')
            : null;

        $filePath = $request->file('file')->store('ebooks', 'private');

        Ebook::create([
            'title' => $data['title'],
            'slug' => $slug,
            'author' => $data['author'] ?? null,
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'currency' => strtoupper($data['currency']),
            'cover_path' => $coverPath,
            'preview_path' => $previewPath,
            'file_path' => $filePath,
            'status' => $data['status'],
        ]);

        return redirect()->route('admin.ebooks.index');
    }

    public function edit(Ebook $ebook)
    {
        return Inertia::render('Admin/Ebooks/Edit', [
            'ebook' => $ebook,
        ]);
    }

    public function update(Request $request, Ebook $ebook)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'author' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|string|size:3',
            'status' => 'required|in:draft,published',
            'cover' => 'nullable|image|max:4096',
            'preview' => 'nullable|file|mimes:pdf|max:10240',
            'file' => 'nullable|file|mimes:pdf|max:51200',
        ]);

        $slug = $data['slug'] ? Str::slug($data['slug']) : Str::slug($data['title']);
        if ($slug !== $ebook->slug) {
            $base = $slug;
            $i = 2;
            while (Ebook::where('slug', $slug)->where('id', '!=', $ebook->id)->exists()) {
                $slug = "{$base}-{$i}";
                $i++;
            }
        }

        if ($request->file('cover')) {
            if ($ebook->cover_path) Storage::disk('public')->delete($ebook->cover_path);
            $ebook->cover_path = $request->file('cover')->store('covers', 'public');
        }

        if ($request->file('preview')) {
            if ($ebook->preview_path) Storage::disk('public')->delete($ebook->preview_path);
            $ebook->preview_path = $request->file('preview')->store('previews', 'public');
        }

        if ($request->file('file')) {
            if ($ebook->file_path) Storage::disk('private')->delete($ebook->file_path);
            $ebook->file_path = $request->file('file')->store('ebooks', 'private');
        }

        $ebook->fill([
            'title' => $data['title'],
            'slug' => $slug,
            'author' => $data['author'] ?? null,
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'currency' => strtoupper($data['currency']),
            'status' => $data['status'],
        ])->save();

        return redirect()->route('admin.ebooks.index');
    }

    public function destroy(Ebook $ebook)
    {
        if ($ebook->cover_path) Storage::disk('public')->delete($ebook->cover_path);
        if ($ebook->preview_path) Storage::disk('public')->delete($ebook->preview_path);
        if ($ebook->file_path) Storage::disk('private')->delete($ebook->file_path);

        $ebook->delete();

        return redirect()->route('admin.ebooks.index');
    }
}