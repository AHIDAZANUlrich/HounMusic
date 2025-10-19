<x-app-layout>
    <h1 class="text-3xl font-bold mb-6">{{ $categoryName ?? 'Toutes les musiques' }}</h1>

    <!-- Filtre par Vodoun -->
    <div class="mb-6 flex flex-wrap gap-2">
        <a href="{{ route('songs.index') }}" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">Tout</a>
        @foreach ($categories as $cat)
            <a href="{{ route('categories.songs', $cat->id) }}" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">{{ $cat->name }}</a>
        @endforeach
    </div>

    <!-- Musiques -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach ($songs as $song)
            <div class="bg-white shadow rounded-lg p-4 flex flex-col justify-between">
                <div>
                    <h2 class="text-xl font-semibold mb-1">{{ $song->title }}</h2>
                    <p class="text-sm text-gray-600 mb-2">
                        🎤 {{ $song->artist->name ?? 'Artiste inconnu' }}  
                        🎶 Album : {{ $song->album->title ?? 'Aucun' }}  
                        🪘 Vodoun : {{ $song->category->name ?? 'Non défini' }}
                    </p>

                    <!-- Lecteur audio -->
                    @if($song->file_path)
                        <audio controls class="w-full mb-2">
                            <source src="{{ asset('storage/'.$song->file_path) }}" type="audio/mpeg">
                            Votre navigateur ne supporte pas la lecture audio.
                        </audio>
                    @endif
                </div>

                <!-- Actions -->
                <div class="flex justify-between items-center mt-2">
                    <a href="{{ route('songs.detail', $song->id) }}" class="text-blue-600 hover:underline">▶ Écouter</a>
                    <form method="POST" action="{{ route('likes.toggle', $song->id) }}">
                        @csrf
                        <button type="submit" class="text-red-600">
                            ❤️ {{ $song->likes->count() }}
                        </button>
                    </form>
                </div>

                <!-- Commentaires -->
                <div class="mt-4">
                    @auth
                    <form method="POST" action="{{ route('comments.store', $song->id) }}" class="mb-2">
                        @csrf
                        <textarea name="content" rows="2" class="w-full p-2 border rounded" placeholder="Écrire un commentaire..."></textarea>
                        <button type="submit" class="mt-1 px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-500">Envoyer</button>
                    </form>
                    @else
                        <p class="text-gray-600">Connectez-vous pour commenter.</p>
                    @endauth

                    @foreach($song->comments as $comment)
                        <div class="border-t py-1">
                            <span class="font-semibold">{{ $comment->user->name ?? 'Utilisateur' }}</span> :
                            <span>{{ $comment->content }}</span>
                            <div class="text-xs text-gray-500">{{ $comment->created_at->format('d/m/Y H:i') }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</x-app-layout>
