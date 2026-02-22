<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Ebook;
use Illuminate\Http\Request;

class LibraryController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Hypothèse: relation many-to-many purchases: $user->ebooks()
        // Adapte si ton modèle est Order/OrderItem.
        $ebooks = $user->ebooks()
            ->latest('pivot_created_at')
            ->paginate(12)
            ->through(fn ($e) => [
                'id' => $e->id,
                'title' => $e->title,
                'author' => $e->author,
                'slug' => $e->slug,
                'cover_path' => $e->cover_path,
                'currency' => $e->currency,
                'price' => $e->price,
                'purchased_at' => optional($e->pivot)->created_at?->toDateTimeString(),
            ]);

        return inertia('User/Library/Index', [
            'ebooks' => $ebooks,
        ]);
    }

    public function download(Request $request, Ebook $ebook)
    {
        $user = $request->user();

        // 🔒 Check achat
        $hasAccess = $user->ebooks()->where('ebooks.id', $ebook->id)->exists();
        abort_unless($hasAccess, 403);

        abort_unless($ebook->file_path, 404);

        // Renvoie un téléchargement direct depuis le disk "public"
        return response()->download(
            storage_path('app/public/' . $ebook->file_path),
            $ebook->slug . '.pdf',
            ['Content-Type' => 'application/pdf']
        );
    }
}