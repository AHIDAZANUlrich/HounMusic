<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Song extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre', 'artist_id', 'album_id', 'category_id', 'fichier_url', 'duree', 'status'
    ];

    // Une chanson appartient à un artiste
    public function artist() {
        return $this->belongsTo(Artist::class);
    }

    // Une chanson peut appartenir à un album
    public function album() {
        return $this->belongsTo(Album::class);
    }

    // Une chanson appartient à une catégorie
    public function category() {
        return $this->belongsTo(Category::class);
    }

    // Une chanson peut être dans plusieurs playlists
    public function playlists() {
        return $this->belongsToMany(Playlist::class, 'playlist_song', 'song_id', 'playlist_id');
    }

    // Relation avec commentaires
    public function comments() {
        return $this->hasMany(Comment::class);
    }

    // Relation avec likes
    public function likes() {
        return $this->hasMany(Like::class);
    }
}
