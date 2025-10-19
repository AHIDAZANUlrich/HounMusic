@extends('layouts.app')

@section('title', $song->title)

@section('content')
<div class="max-w-4xl mx-auto p-4">

    <!-- Titre de la musique -->
    <h1 class="text-3xl font-bold mb-4">{{ $song->title }}</h1>

    <!-- Informations -->
    <p class="text-gray-700 mb-2">
        🎤 Artiste : {{ $song->artist->name ?? 'Artiste inconnu' }} <br>
        🎶 Album : {{ $song->album->title ?? 'Aucun' }} <br>
        🪘 Vodoun : {{ $song->category->name ?? 'Non défini' }} <br>
        ⏱ Durée : {{ $song->duree ?? 'Inconnue' }}
    </p>

    <!-- Lecteur audio -->
    <div class="my-4">
        <audio controls class="w-full">
            <source src="{{ asset('storage/'.$song->fichier_url) }}" type="audio/mpeg">
            Votre navigateur ne supporte pas la lecture audio.
        </audio>
    </div>

    <!-- Like -->
    <div class="my-4">
        <form method="POST" action="{{ route('likes.toggle', $song->id) }}">
            @csrf
            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-500">
                ❤️ {{ $song->likes->count() }}
            </button>
        </form>
    </div>

    <!-- Commentaires -->
    <div class="mt-6">
        <h2 class="text-2xl font-bold mb-4">Commentaires</h2>

        @auth
        <form method="POST" action="{{ route('comments.store', $song->id) }}" class="mb-4">
            @csrf
            <textarea name="content" rows="3" class="w-full p-2 border rounded" placeholder="Écrire un commentaire..."></textarea>
            <button type="submit" class="mt-2 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-500">
                Envoyer
            </button>
        </form>
        @else
        <p class="mb-4 text-gray-600">Connectez-vous pour commenter.</p>
        @endauth

        @foreach($song->comments as $comment)
        <div class="border-b py-2">
            <span class="font-semibold">{{ $comment->user->name ?? 'Utilisateur' }}</span> :
            <span>{{ $comment->content }}</span>
            <div class="text-xs text-gray-500">{{ $comment->created_at->format('d/m/Y H:i') }}</div>
        </div>
        @endforeach
    </div>
</div>
@endsection
