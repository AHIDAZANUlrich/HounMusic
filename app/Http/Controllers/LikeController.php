<?php

namespace App\Http\Controllers;

use App\Models\Like;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggle($songId)
    {
        $like = Like::where('user_id', auth()->id())
                    ->where('song_id', $songId)
                    ->first();

        if ($like) {
            $like->delete();
            return redirect()->back()->with('success', 'Vous avez retiré votre like.');
        }

        Like::create([
            'user_id' => auth()->id(),
            'song_id' => $songId,
        ]);

        return redirect()->back()->with('success', 'Vous avez aimé cette musique.');
    }
}
