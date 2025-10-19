<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
    // Liste de toutes les catégories
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    // Musiques d’une catégorie
    public function showSongs($id)
    {
        if ($id === 'all') {
            return redirect()->route('songs.index');
        }

        $category = Category::findOrFail($id);
        $songs = $category->songs()->with(['artist', 'album', 'likes', 'comments.user'])->get();
        $categories = Category::all();

        return view('songs.index', [
            'songs' => $songs,
            'categories' => $categories,
            'categoryName' => $category->name
        ]);
    }
}
