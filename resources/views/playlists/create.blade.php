@extends('layouts.app')

@section('title', 'Créer une playlist')

@section('content')
    <h1 class="text-2xl font-bold mb-4">➕ Créer une playlist</h1>

    <form action="{{ route('playlists.store') }}" method="POST" class="bg-white shadow rounded-lg p-6">
        @csrf
        <div class="mb-4">
            <label for="name" class="block font-semibold">Nom de la playlist</label>
            <input type="text" name="name" id="name" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label for="songs" class="block font-semibold">Sélectionner des musiques</label>
            <select name="songs[]" id="songs" class="w-full border rounded p-2" multiple>
                @foreach ($songs as $song)
                    <option value="{{ $song->id }}">{{ $song->title }}</option>
                @endforeach
            </select>
            <p class="text-gray-500 text-sm mt-1">💡 Maintenez CTRL (ou CMD sur Mac) pour sélectionner plusieurs musiques.</p>
        </div>

        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">
            ✅ Enregistrer
        </button>
    </form>
@endsection
