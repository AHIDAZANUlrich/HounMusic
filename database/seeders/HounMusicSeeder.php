<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class HounMusicSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();

        // ✅ Catégories (Vodoun)
        DB::table('categories')->insert([
            ['nom' => 'Sakpata', 'description' => 'Vodoun Sakpata', 'created_at' => $now, 'updated_at' => $now],
            ['nom' => 'Thron', 'description' => 'Vodoun Thron', 'created_at' => $now, 'updated_at' => $now],
            ['nom' => 'Dan', 'description' => 'Vodoun Dan', 'created_at' => $now, 'updated_at' => $now],
            ['nom' => 'Fa', 'description' => 'Vodoun Fa', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // ✅ Artistes
        DB::table('artists')->insert([
            ['nom' => 'Artiste 1', 'created_at' => $now, 'updated_at' => $now],
            ['nom' => 'Artiste 2', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // ✅ Albums
        DB::table('albums')->insert([
            ['nom' => 'Album 1', 'artist_id' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nom' => 'Album 2', 'artist_id' => 2, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // ✅ Musiques
        DB::table('songs')->insert([
            [
                'titre' => 'Chanson 1',
                'artist_id' => 1,
                'album_id' => 1,
                'category_id' => 1,
                'fichier_url' => 'songs/chanson1.mp3',
                'duree' => '03:45',
                'date_ajout' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'titre' => 'Chanson 2',
                'artist_id' => 2,
                'album_id' => 2,
                'category_id' => 2,
                'fichier_url' => 'songs/chanson2.mp3',
                'duree' => '04:12',
                'date_ajout' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // ✅ Playlists
        DB::table('playlists')->insert([
            ['nom' => 'Playlist 1', 'user_id' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nom' => 'Playlist 2', 'user_id' => 2, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // ✅ Playlist-Songs (pivot)
        DB::table('playlist_song')->insert([
            ['playlist_id' => 1, 'song_id' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['playlist_id' => 1, 'song_id' => 2, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
