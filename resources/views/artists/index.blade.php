@extends('layouts.app')

@section('title', 'Tous les artistes')

@section('content')
    <h1 class="text-2xl font-bold mb-4">🎤 Tous les artistes</h1>

    <a href="{{ route('artists.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">
        ➕ Ajouter un artiste
    </a>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach ($artists as $artist)
            <div class="bg-white shadow rounded-lg p-4">
                <h2 class="text-lg font-semibold">{{ $artist->name }}</h2>
                <p class="text-gray-600 text-sm">Biographie : {{ Str::limit($artist->bio, 80) }}</p>

                <div class="mt-3">
                    <a href="{{ route('artists.detail', $artist->id) }}" class="text-blue-600">
                        🔍 Voir détails
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@endsection
