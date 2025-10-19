<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use Illuminate\Http\Request;

class ArtistController extends Controller
{
    public function index()
    {
        $artists = Artist::all();
        return view('artists.index', compact('artists'));
    }

    public function detail($id)
    {
        $artist = Artist::with('albums.songs')->findOrFail($id);
        return view('artists.show', compact('artist'));
    }

    public function create()
    {
        return view('artists.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string']);
        Artist::create($request->all());

        return redirect()->route('artists.index')->with('success', 'Artiste ajouté.');
    }
}
