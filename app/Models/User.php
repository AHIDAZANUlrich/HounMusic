<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;


class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = ['nom', 'email', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    // Relation avec playlists
    public function playlists() {
        return $this->hasMany(Playlist::class);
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
