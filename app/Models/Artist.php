<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Artist extends Model
{
    protected $fillable = ['nom', 'bio', 'photo_url'];

    // Un artiste peut avoir plusieurs albums
    public function albums() {
        return $this->hasMany(Album::class);
    }

    // Un artiste peut avoir plusieurs chansons
    public function songs() {
        return $this->hasMany(Song::class);
    }
}
