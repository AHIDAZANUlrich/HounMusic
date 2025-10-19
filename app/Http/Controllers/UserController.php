<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function profile($id)
    {
        $user = User::with('playlists')->findOrFail($id);
        return view('users.profile', compact('user'));
    }
}
