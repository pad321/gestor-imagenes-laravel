<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controllers\HasMiddleware;

class AlbumController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            'auth',
        ];
    }

    /** GET /albums — Listar álbumes del usuario */
    public function index()
    {
        $albums = Auth::user()
            ->albums()
            ->withCount('photos')
            ->latest()
            ->get();

        return view('albums.index', compact('albums'));
    }

    /** GET /albums/{album} — Ver fotos de un álbum */
    public function show(Album $album)
    {
        abort_if($album->user_id !== Auth::id(), 403);

        $album->load('photos');

        return view('albums.show', compact('album'));
    }

    /** POST /albums — Crear nuevo álbum */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:150',
            'description' => 'nullable|string',
        ]);

        Auth::user()->albums()->create([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('albums.index')
            ->with('success', 'Álbum creado con éxito.');
    }

    /** DELETE /albums/{album} — Eliminar álbum */
    public function destroy(Album $album)
    {
        abort_if($album->user_id !== Auth::id(), 403);
        $album->delete();

        return back()->with('success', 'Álbum eliminado de forma permanente.');
    }
}