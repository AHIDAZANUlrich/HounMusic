<?php

namespace App\Http\Controllers;

use App\Models\Song;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, $songId)
    {
        $request->validate(['content' => 'required|string']);

        Comment::create([
            'song_id' => $songId,
            'user_id' => auth()->id() ?? 1, // utilisateur connecté ou par défaut
            'content' => $request->content
        ]);

        return redirect()->route('songs.detail', $songId)->with('success', 'Commentaire ajouté.');
    }
}
