<?php

namespace App\Http\Controllers;

use App\Models\Playlist;
use Illuminate\Http\Request;

class PlaylistController extends Controller
{
    public function index()
    {
        $playlists = Playlist::with('user')->get();
        return view('playlists.index', compact('playlists'));
    }

    public function show($id)
    {
        $playlist = Playlist::with('songs')->findOrFail($id);
        return view('playlists.show', compact('playlist'));
    }

    public function create()
    {
        return view('playlists.create');
    }

    public function store(Request $request)
    {
        $request->validate(['title' => 'required|string']);

        Playlist::create([
            'title' => $request->title,
            'user_id' => auth()->id() ?? 1,
        ]);

        return redirect()->route('playlists.index')->with('success', 'Playlist créée.');
    }
}
