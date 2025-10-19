<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    protected $fillable = ['titre', 'artist_id', 'date_sortie', 'cover_url'];

    // Un album appartient à un artiste
    public function artist() {
        return $this->belongsTo(Artist::class);
    }

    // Un album a plusieurs chansons
    public function songs() {
        return $this->hasMany(Song::class);
    }
}
