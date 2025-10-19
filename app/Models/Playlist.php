<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Playlist extends Model
{
    protected $fillable = ['titre', 'user_id'];

    // Une playlist appartient à un utilisateur
    public function user() {
        return $this->belongsTo(User::class);
    }

    // Une playlist a plusieurs chansons
    public function songs() {
        return $this->belongsToMany(Song::class, 'playlist_song', 'playlist_id', 'song_id');
    }
}
