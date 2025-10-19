@extends('layouts.app')

@section('title', 'Ajouter un album')

@section('content')
    <h1 class="text-2xl font-bold mb-4">➕ Ajouter un album</h1>

    <form action="{{ route('albums.store') }}" method="POST" class="bg-white shadow rounded-lg p-6">
        @csrf
        <div class="mb-4">
            <label for="title" class="block font-semibold">Titre de l’album</label>
            <input type="text" name="title" id="title" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label for="artist_id" class="block font-semibold">Artiste</label>
            <select name="artist_id" id="artist_id" class="w-full border rounded p-2">
                @foreach ($artists as $artist)
                    <option value="{{ $artist->id }}">{{ $artist->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label for="year" class="block font-semibold">Année</label>
            <input type="number" name="year" id="year" class="w-full border rounded p-2" min="1900" max="2100">
        </div>

        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">
            ✅ Enregistrer
        </button>
    </form>
@endsection
