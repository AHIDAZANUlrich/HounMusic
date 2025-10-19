@extends('layouts.app')

@section('title', 'Ajouter un artiste')

@section('content')
    <h1 class="text-2xl font-bold mb-4">➕ Ajouter un artiste</h1>

    <form action="{{ route('artists.store') }}" method="POST" class="bg-white shadow rounded-lg p-6">
        @csrf
        <div class="mb-4">
            <label for="name" class="block font-semibold">Nom de l’artiste</label>
            <input type="text" name="name" id="name" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label for="bio" class="block font-semibold">Biographie</label>
            <textarea name="bio" id="bio" rows="4" class="w-full border rounded p-2"></textarea>
        </div>

        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">
            ✅ Enregistrer
        </button>
    </form>
@endsection
