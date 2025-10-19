<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>HounMusic - Accueil</title>

  {{-- Tailwind via CDN (rapide et direct pour tester) --}}
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.3/dist/tailwind.min.css" rel="stylesheet">
  <style>
    /* Masquer la scrollbar horizontale */
    .scrollbar-hide::-webkit-scrollbar { display: none; }
    #player {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      background: #111;
      color: white;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0.5rem 1rem;
      z-index: 10000;
    }
  </style>
</head>
<body class="bg-gray-900 text-white">

<!-- HEADER -->
<header class="flex justify-between items-center p-4 bg-black sticky top-0 z-50">
  <div class="text-2xl font-bold text-yellow-400">HounMusic</div>
  <nav class="space-x-4">
    <a href="/" class="hover:text-yellow-400">Accueil</a>
    <a href="/explorer" class="hover:text-yellow-400">Explorer</a>
    <a href="/login_utilisateur" class="hover:text-yellow-400">Connexion</a>
  </nav>
</header>

<!-- HERO -->
<section class="text-center p-8 bg-[url('/images/hero.jpg')] bg-cover bg-center">
  <div class="bg-black/60 p-6 rounded-lg inline-block">
    <h1 class="text-4xl md:text-6xl text-yellow-400 font-bold mb-4">Découvrez l’âme de la musique vodoun</h1>
    <p class="text-gray-300 mb-6">Écoutez, vibrez et partagez les sonorités sacrées du Bénin.</p>

    <!-- RECHERCHE -->
    <form action="{{ route('recherche') }}" method="GET" class="flex flex-col md:flex-row justify-center gap-2">
      <input type="text" name="vodoun" value="{{ request('vodoun') }}" placeholder="Type de Vodoun..."
        class="p-2 rounded text-black w-full md:w-1/4">
      <input type="text" name="artiste" value="{{ request('artiste') }}" placeholder="Nom d’un artiste..."
        class="p-2 rounded text-black w-full md:w-1/4">
      <button type="submit" class="bg-yellow-400 text-black px-6 rounded font-bold hover:bg-yellow-500">Rechercher</button>
    </form>
  </div>
</section>

<!-- CARROUSEL MUSIQUES -->
<section class="p-6">
  <h2 class="text-2xl text-yellow-400 mb-4 text-center">🎶 À la une</h2>
  <div class="flex gap-4 overflow-x-auto scrollbar-hide snap-x snap-mandatory">
    @forelse($musiques as $musique)
      <div class="flex-none w-48 bg-gray-800 rounded-xl p-3 snap-start hover:scale-105 transition-transform duration-300">
        <img src="{{ $musique->pochette ?? '/images/default_music.jpg' }}" alt="{{ $musique->titre }}" class="w-full h-32 object-cover rounded-lg mb-2">
        <p class="font-bold text-center text-yellow-300 mb-1">{{ $musique->titre }}</p>
        <p class="text-center text-sm text-gray-400 mb-1">{{ $musique->artiste }}</p>
        <p class="text-xs text-center text-yellow-500 mb-2">{{ $musique->type_vodoun }}</p>
        @if($musique->type === 'audio')
          <audio id="media{{ $musique->id }}" src="{{ $musique->fichier_audio }}"></audio>
        @else
          <video id="media{{ $musique->id }}" src="{{ $musique->fichier_video }}" class="rounded-lg hidden"></video>
        @endif
        <button class="w-full mt-1 bg-yellow-400 text-black py-1 rounded hover:bg-yellow-500 transition"
          onclick="playTrack('{{ $musique->id }}', '{{ $musique->type }}')">▶️ Lire</button>
      </div>
    @empty
      <p class="text-center w-full text-gray-400">Aucune musique trouvée pour cette recherche.</p>
    @endforelse
  </div>
</section>

<!-- LECTEUR FIXE -->
<div id="player">
  <div id="track-title" class="flex-1 truncate">Aucune musique en lecture</div>
  <div class="flex items-center space-x-2">
    <button onclick="prevTrack()">⏮</button>
    <button id="play-btn" onclick="toggleCentralPlay()">▶️</button>
    <button onclick="nextTrack()">⏭</button>
  </div>
  <input type="range" id="progress" value="0" min="0" max="100" class="w-1/3">
  <audio id="central-audio" class="hidden"></audio>
  <video id="central-video" class="hidden w-32 h-16"></video>
</div>

<script>
let centralAudio = document.getElementById('central-audio');
let centralVideo = document.getElementById('central-video');
let playBtn = document.getElementById('play-btn');
let trackTitle = document.getElementById('track-title');
let progress = document.getElementById('progress');
let tracks = [];
let currentTrackIndex = 0;

document.querySelectorAll('[id^="media"]').forEach((el, idx)=>{
  let type = el.tagName.toLowerCase() === 'audio' ? 'audio' : 'video';
  let title = el.parentElement.querySelector('.font-bold').textContent;
  tracks.push({src: el.src, type: type, title: title});
});

function loadTrack(index){
  let t = tracks[index];
  trackTitle.textContent = "🎵 " + t.title;
  if(t.type === 'audio'){
    centralVideo.pause(); centralVideo.classList.add('hidden');
    centralAudio.src = t.src; centralAudio.classList.remove('hidden');
    centralAudio.currentTime = 0; centralAudio.play();
  } else {
    centralAudio.pause(); centralAudio.classList.add('hidden');
    centralVideo.src = t.src; centralVideo.classList.remove('hidden');
    centralVideo.currentTime = 0; centralVideo.play();
  }
  playBtn.textContent = '⏸';
  currentTrackIndex = index;
}

function playTrack(id){
  let idx = tracks.findIndex(t => t.src.includes(id));
  if(idx !== -1) loadTrack(idx);
}

function toggleCentralPlay(){
  let t = tracks[currentTrackIndex];
  if(t.type === 'audio'){
    centralAudio.paused ? centralAudio.play() : centralAudio.pause();
    playBtn.textContent = centralAudio.paused ? '▶️' : '⏸';
  } else {
    centralVideo.paused ? centralVideo.play() : centralVideo.pause();
    playBtn.textContent = centralVideo.paused ? '▶️' : '⏸';
  }
}

function nextTrack(){
  currentTrackIndex = (currentTrackIndex + 1) % tracks.length;
  loadTrack(currentTrackIndex);
}

function prevTrack(){
  currentTrackIndex = (currentTrackIndex - 1 + tracks.length) % tracks.length;
  loadTrack(currentTrackIndex);
}

centralAudio.addEventListener('timeupdate', ()=>{ progress.value = (centralAudio.currentTime / centralAudio.duration) * 100; });
centralVideo.addEventListener('timeupdate', ()=>{ progress.value = (centralVideo.currentTime / centralVideo.duration) * 100; });
progress.addEventListener('input', ()=>{
  let val = progress.value / 100;
  let t = tracks[currentTrackIndex];
  if(t.type === 'audio') centralAudio.currentTime = val * centralAudio.duration;
  else centralVideo.currentTime = val * centralVideo.duration;
});
</script>

</body>
</html>
