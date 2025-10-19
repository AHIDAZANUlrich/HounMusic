<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Artist;
use Illuminate\Http\Request;

class AlbumController extends Controller
{
    public function index()
    {
        $albums = Album::with('artist')->get();
        return view('albums.index', compact('albums'));
    }

    public function detail($id)
    {
        $album = Album::with('songs')->findOrFail($id);
        return view('albums.show', compact('album'));
    }

    public function create()
    {
        $artists = Artist::all();
        return view('albums.create', compact('artists'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'artist_id' => 'required|exists:artists,id',
        ]);

        Album::create($request->all());

        return redirect()->route('albums.index')->with('success', 'Album ajouté.');
    }
}
