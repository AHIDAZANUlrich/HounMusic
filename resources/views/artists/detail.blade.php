@extends('layouts.app')

@section('title', $artist->name)

@section('content')
    <h1 class="text-2xl font-bold mb-4">🎤 {{ $artist->name }}</h1>

    <p class="mb-4 text-gray-700">{{ $artist->bio ?? 'Aucune biographie disponible.' }}</p>

    <h2 class="text-xl font-semibold mb-2">🎶 Musiques de cet artiste :</h2>
    <ul class="list-disc pl-6">
        @forelse ($artist->songs as $song)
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
        <a href="{{ route('artists.index') }}" class="text-gray-600">⬅ Retour aux artistes</a>
    </div>
@endsection
