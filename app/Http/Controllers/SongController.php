<?php

namespace App\Http\Controllers;

use App\Models\Song;
use App\Models\Category;
use Illuminate\Http\Request;

class SongController extends Controller
{
    // Toutes les musiques
    public function index()
    {
        $songs = Song::with(['artist', 'album', 'category', 'likes', 'comments.user'])->get();
        $categories = Category::all();

        return view('songs.index', [
            'songs' => $songs,
            'categories' => $categories,
            'categoryName' => 'Toutes les musiques'
        ]);
    }

    // Page détail d'une musique
    public function detail($id)
    {
        $song = Song::with(['artist', 'album', 'category', 'likes', 'comments.user'])->findOrFail($id);
        $categories = Category::all();

        return view('songs.index', [
            'songs' => [$song],
            'categories' => $categories,
            'categoryName' => $song->category->name ?? 'Détail musique'
        ]);
    }
}
