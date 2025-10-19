@extends('layouts.app')

@section('title', 'HounMusic - Accueil')

@section('content')
<div class="container mx-auto p-4">

    <h1 class="text-3xl font-bold mb-6 text-center">HounMusic 🎶</h1>

    <!-- Filtre Vodoun -->
    <div class="flex justify-center mb-6 gap-2 flex-wrap">
        <a href="{{ route('songs.index') }}" class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-700">Tout</a>
        @foreach($categories as $category)
            <a href="{{ route('categories.songs', $category->id) }}" class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-700">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    <!-- Musiques -->
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($songs as $song)
        <div class="bg-white shadow rounded-lg p-4 flex flex-col justify-between">
            <div>
                <h2 class="text-xl font-semibold mb-2">{{ $song->title }}</h2>
                <p class="text-sm text-gray-600 mb-1">🎤 {{ $song->artist->name ?? 'Artiste inconnu' }}</p>
                <p class="text-sm text-gray-600 mb-1">🎶 Album: {{ $song->album->title ?? 'Aucun' }}</p>
                <p class="text-sm text-gray-600 mb-1">🪘 Vodoun: {{ $song->category->name ?? 'Non défini' }}</p>
            </div>
            <div class="mt-4 flex justify-between items-center">
                <a href="{{ route('songs.detail', $song->id) }}" class="text-blue-600 hover:underline">▶ Écouter</a>

                <form method="POST" action="{{ route('likes.toggle', $song->id) }}">
                    @csrf
                    <button type="submit" class="text-red-600 hover:text-red-800">
                        ❤️ {{ $song->likes->count() }}
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Optionnel : message flash -->
@if(session('success'))
<div class="fixed bottom-4 right-4 bg-green-500 text-white px-4 py-2 rounded shadow">
    {{ session('success') }}
</div>
@endif

@endsection

@push('styles')
<style>
    body {
        background-color: #f9f9f9;
        font-family: Arial, sans-serif;
    }
    a {
        transition: all 0.2s;
    }
</style>
@endpush
