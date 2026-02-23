<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Ebook;
use Illuminate\Http\Request;

class EbookCatalogController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();

        $ebooks = Ebook::query()
            ->where('status', 'published')
            ->when($q, fn ($qr) => $qr->where(function ($w) use ($q) {
                $w->where('title', 'like', "%{$q}%")
                  ->orWhere('author', 'like', "%{$q}%");
            }))
            ->latest()
            ->paginate(12)
            ->withQueryString()
            ->through(fn ($e) => [
                'id' => $e->id,
                'title' => $e->title,
                'author' => $e->author,
                'slug' => $e->slug,
                'cover_path' => $e->cover_path,
                'price' => $e->price,
                'currency' => $e->currency,
            ]);

        return inertia('Public/Ebooks/Index', [
            'ebooks' => $ebooks,
            'filters' => ['q' => $q],
        ]);
    }

    public function show(Ebook $ebook)
    {
        abort_unless($ebook->status === 'published', 404);

        return inertia('Public/Ebooks/Show', [
            'ebook' => [
                'id' => $ebook->id,
                'title' => $ebook->title,
                'author' => $ebook->author,
                'slug' => $ebook->slug,
                'description' => $ebook->description,
                'cover_path' => $ebook->cover_path,
                'price' => $ebook->price,
                'currency' => $ebook->currency,
            ],
        ]);
    }
}