@extends('layouts.app')

@section('title', $album->title)

@section('content')
    <h1 class="text-2xl font-bold mb-4">📀 {{ $album->title }}</h1>

    <p class="mb-2">🎤 Artiste : {{ $album->artist->name ?? 'Inconnu' }}</p>
    <p class="mb-4">📅 Année : {{ $album->year ?? 'Non spécifiée' }}</p>

    <h2 class="text-xl font-semibold mb-2">🎶 Musiques de l’album :</h2>
    <ul class="list-disc pl-6">
        @forelse ($album->songs as $song)
            <li>
                <a href="{{ route('songs.detail', $song->id) }}" class="text-blue-600">
                    {{ $song->title }}
                </a>
            </li>
        @empty
            <li class="text-gray-500">Aucune musique trouvée.</li>
        @endforelse
    </ul>

    <div class="mt-6">
        <a href="{{ route('albums.index') }}" class="text-gray-600">⬅ Retour aux albums</a>
    </div>
@endsection
