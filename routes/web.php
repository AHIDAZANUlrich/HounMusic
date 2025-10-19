<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // Données fictives pour tester ton affichage
    $musiques = [
        (object)[
            'id' => 1,
            'titre' => 'Zangbeto Spirit',
            'artiste' => 'Ezin Agossou',
            'type_vodoun' => 'Zangbeto',
            'type' => 'audio',
            'pochette' => '/images/zangbeto.jpg',
            'fichier_audio' => '/musics/zangbeto.mp3',
        ],
        (object)[
            'id' => 2,
            'titre' => 'Dan Vodoun Beats',
            'artiste' => 'Agbohoun Crew',
            'type_vodoun' => 'Dan',
            'type' => 'video',
            'pochette' => '/images/dan.jpg',
            'fichier_video' => '/videos/dan.mp4',
        ],
    ];

    return view('welcome', compact('musiques'));
});
