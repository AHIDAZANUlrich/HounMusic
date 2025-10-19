@extends('layouts.app')

@section('title', 'Tous les albums')

@section('content')
    <h1 class="text-2xl font-bold mb-4">📀 Tous les albums</h1>

    <a href="{{ route('albums.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">
        ➕ Ajouter un album
    </a>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach ($albums as $album)
            <div class="bg-white shadow rounded-lg p-4">
                <h2 class="text-lg font-semibold">{{ $album->title }}</h2>
                <p class="text-gray-600 text-sm">
                    🎤 Artiste : {{ $album->artist->name ?? 'Inconnu' }} <br>
                    📅 Année : {{ $album->year ?? 'Non spécifiée' }}
                </p>

                <div class="mt-3">
                    <a href="{{ route('albums.detail', $album->id) }}" class="text-blue-600">
                        🔍 Voir détails
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@endsection
