<?php
session_start();
require_once 'inclure/config.php';

// Récupérer toutes les musiques/vidéos
$musique = $conn->query("SELECT * FROM musique ORDER BY date_ajout DESC");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>HounMusic - Accueil</title>
<style>
body { margin:0; font-family:Arial,sans-serif; background:#111; color:#fff; }
/* Header */
header { display:flex; justify-content:space-between; align-items:center; padding:1rem 2rem; background:#000; position:sticky; top:0; z-index:1000; }
header .logo { font-size:1.5rem; font-weight:bold; color:gold; }
nav { display:flex; gap:1rem; }
nav a { text-decoration:none; color:white; }
nav a:hover { color:gold; }
.menu-toggle { display:none; font-size:1.8rem; cursor:pointer; }
/* Bannière */
.hero { background:url('images/hero.jpg') center/cover no-repeat; height:60vh; display:flex; flex-direction:column; justify-content:center; align-items:center; text-align:center; padding:0 1rem; }
.hero h1 { font-size:2.2rem; margin-bottom:1rem; }
.hero button { margin:0.5rem; padding:0.8rem 1.5rem; font-size:1rem; border:none; border-radius:30px; background-color:gold; color:black; cursor:pointer; }
.hero button:hover { background-color:orange; }
/* À la une */
.featured { padding:2rem 1rem; }
.featured h2 { margin-bottom:1rem; font-size:1.5rem; color:gold; text-align:center; }
.carousel { display:flex; gap:1rem; overflow-x:auto; scroll-snap-type:x mandatory; padding-bottom:1rem; }
.carousel::-webkit-scrollbar { display:none; }
.music-card { flex:0 0 auto; background:#222; border-radius:15px; width:180px; scroll-snap-align:start; text-align:center; padding:1rem; transition:transform 0.2s; }
.music-card img, .music-card video { width:100%; height:150px; border-radius:10px; object-fit:cover; margin-bottom:0.5rem; }
.music-card p { margin:0.5rem 0; }
.music-card button { padding:0.3rem 0.6rem; border:none; border-radius:10px; background:gold; color:black; cursor:pointer; }
.music-card button:hover { background:orange; }
.music-card:hover { transform:scale(1.05); background:#333; }
/* Catégories */
.categories { padding:2rem 1rem; display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:1.5rem; }
.cat-card { background:#222; padding:1.5rem; border-radius:15px; text-align:center; transition:transform 0.2s; font-size:1.2rem; }
.cat-card:hover { transform:scale(1.05); background:#333; }
/* Footer */
footer { text-align:center; padding:1rem; background:#000; margin-top:2rem; font-size:0.9rem; }
/* Lecteur central */
#audio-player { position:fixed; bottom:0; left:0; width:100%; background:#222; color:white; display:flex; align-items:center; justify-content:space-between; padding:0.5rem 1rem; z-index:10000; }
#audio-player input { flex:1; margin:0 1rem; }
/* Responsive */
@media(max-width:768px){nav{display:none; flex-direction:column; background:#000; position:absolute; top:60px; right:0; width:200px; padding:1rem;} nav.show{display:flex;} .menu-toggle{display:block;color:gold;} .hero h1{font-size:1.5rem;} .hero button{font-size:0.9rem; padding:0.6rem 1.2rem;} .music-card{width:140px;} .music-card img, .music-card video{height:120px;}}
</style>
</head>
<body>

<header>
  <div class="logo">HounMusic</div>
  <div class="menu-toggle" onclick="toggleMenu()">☰</div>
  <nav id="menu">
    <a href="#">Accueil</a>
    <a href="#">Explorer</a>
    <a href="#">Connexion</a>
    <a href="#">Inscription</a>
  </nav>
</header>

<section class="hero">
  <h1>Découvrez l’âme de la musique vodoun</h1>
  <div>
    <button>Explorer</button>
    <button>Connexion</button>
  </div>
</section>

<section class="featured">
  <h2>🎶 À la une</h2>
  <div class="carousel">
    <?php while($row = $musique->fetch_assoc()): ?>
    <div class="music-card">
      <?php if($row['pochette']): ?>
        <img src="<?php echo $row['pochette']; ?>" alt="<?php echo $row['titre']; ?>">
      <?php else: ?>
        <img src="images/music_placeholder.jpg" alt="<?php echo $row['titre']; ?>">
      <?php endif; ?>
      <p><?php echo $row['titre']; ?></p>

      <?php
      $ext = pathinfo($row['fichier_media'], PATHINFO_EXTENSION);
      if(in_array(strtolower($ext), ['mp4','webm'])): ?>
        <video src="<?php echo $row['fichier_media']; ?>" muted></video>
      <?php else: ?>
        <audio src="<?php echo $row['fichier_media']; ?>"></audio>
      <?php endif; ?>

      <button>▶️ Play</button>
    </div>
    <?php endwhile; ?>
  </div>
</section>

<section class="categories">
  <div class="cat-card">🎤 Chants rituels</div>
  <div class="cat-card">🥁 Tambours vodoun</div>
  <div class="cat-card">🎼 Vodoun moderne</div>
</section>

<footer>© 2025 HounMusic - Tous droits réservés</footer>

<div id="audio-player">
  <div id="track-info"><span id="track-title">Aucune musique</span></div>
  <div id="player-controls">
    <button onclick="prevTrack()">⏮</button>
    <button onclick="toggleCentralPlay()">▶️</button>
    <button onclick="nextTrack()">⏭</button>
  </div>
  <input type="range" id="player-progress" value="0" min="0" max="100" step="0.1">
  <video id="central-audio" controls style="max-height:70px;"></video>
</div>

<script>
let centralAudio = document.getElementById('central-audio');
let playButton = document.querySelector('#player-controls button:nth-child(2)');
let trackTitle = document.getElementById('track-title');
let progressBar = document.getElementById('player-progress');

let tracks = [];
let currentTrackIndex = 0;

document.querySelectorAll('.music-card').forEach(card => {
  let mediaElem = card.querySelector('audio, video');
  tracks.push({ title: card.querySelector('p').textContent, src: mediaElem.src, type: mediaElem.tagName });

  card.querySelector('button').addEventListener('click', () => {
    currentTrackIndex = Array.from(card.parentNode.children).indexOf(card);
    loadCentralTrack(currentTrackIndex);
    centralAudio.play();
  });
});

function loadCentralTrack(index){
  let t = tracks[index];
  trackTitle.textContent = t.title;
  if(t.type === 'VIDEO'){
    centralAudio.outerHTML = `<video id="central-audio" src="${t.src}" controls style="max-height:70px;"></video>`;
  } else {
    centralAudio.outerHTML = `<audio id="central-audio" src="${t.src}" controls style="max-height:70px;"></audio>`;
  }
  centralAudio = document.getElementById('central-audio');
  centralAudio.play();
}

function toggleCentralPlay(){ if(centralAudio.paused){ centralAudio.play(); } else { centralAudio.pause(); } }

function nextTrack(){ currentTrackIndex = (currentTrackIndex+1)%tracks.length; loadCentralTrack(currentTrackIndex); }
function prevTrack(){ currentTrackIndex = (currentTrackIndex-1+tracks.length)%tracks.length; loadCentralTrack(currentTrackIndex); }

function toggleMenu(){ document.getElementById("menu").classList.toggle("show"); }
</script>

</body>
</html>
