@extends('layouts.app')

@section('title', 'Toutes les playlists')

@section('content')
    <h1 class="text-2xl font-bold mb-4">🎵 Toutes les playlists</h1>

    <a href="{{ route('playlists.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">
        ➕ Créer une playlist
    </a>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach ($playlists as $playlist)
            <div class="bg-white shadow rounded-lg p-4">
                <h2 class="text-lg font-semibold">{{ $playlist->name }}</h2>
                <p class="text-sm text-gray-600">
                    👤 Créée par : {{ $playlist->user->name ?? 'Inconnu' }}
                </p>

                <div class="mt-3">
                    <a href="{{ route('playlists.detail', $playlist->id) }}" class="text-blue-600">
                        🔍 Voir détails
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@endsection
