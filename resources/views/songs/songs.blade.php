<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>🎶 HounMusic</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 1rem; background: #f9f9f9; }
        h1 { color: #333; }
        .song-card {
            background: white;
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 0.5rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .song-title { font-size: 1.2rem; font-weight: bold; }
        .meta { color: #666; font-size: 0.9rem; }
    </style>
</head>
<body>
    <h1>🎶 Liste des chansons</h1>

    @foreach($songs as $song)
        <div class="song-card">
            <div class="song-title">{{ $song->titre }}</div>
            <div class="meta">
                Artiste : {{ $song->artist->nom ?? 'Inconnu' }} <br>
                Album : {{ $song->album->nom ?? 'Inconnu' }} <br>
                Catégorie : {{ $song->category->nom ?? 'Sans catégorie' }} <br>
                Durée : {{ $song->duree }}
            </div>
        </div>
    @endforeach

</body>
</html>
