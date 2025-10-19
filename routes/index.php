<?php
session_start();
require_once 'inclure/config.php';

// Sélectionne toutes les musiques et vidéos, ordre décroissant
$musique = $conn->query("SELECT * FROM musique ORDER BY date_ajout DESC");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>HounMusic - Accueil</title>
<style>
/* ===================== RESET & BODY ===================== */
* { box-sizing: border-box; margin:0; padding:0; }
body { font-family: Arial, sans-serif; background-color: #111; color:#fff; }

/* ===================== HEADER ===================== */
header {
  display: flex; justify-content: space-between; align-items: center;
  padding: 1rem 2rem; background-color: #000; position: sticky; top:0; z-index:1000;
}
header .logo { font-size: 1.6rem; font-weight: bold; color: gold; }
nav { display:flex; gap:1rem; }
nav a { text-decoration:none; color:#fff; font-size:1rem; transition:0.2s; }
nav a:hover { color: gold; }
.menu-toggle { display:none; font-size:1.8rem; cursor:pointer; }

/* ===================== HERO ===================== */
.hero {
  background: url('images/hero.jpg') center/cover no-repeat;
  height: 60vh; display:flex; flex-direction:column; justify-content:center; align-items:center; text-align:center;
  padding:0 1rem;
}
.hero h1 { font-size:2.2rem; margin-bottom:1rem; color:#ffd700; }
.hero button {
  margin:0.5rem; padding:0.8rem 1.5rem; font-size:1rem;
  border:none; border-radius:30px; background-color: gold; color:black; cursor:pointer; transition:0.2s;
}
.hero button:hover { background-color: orange; }
.hero div button {
  margin:0.5rem; padding:0.8rem 1.5rem; font-size:1rem;
  border:none; border-radius:30px; cursor:pointer; transition:0.2s;
}
.hero div button:hover { opacity:0.8; }

@media(max-width:768px){
  .hero div { display:flex; flex-direction:column; gap:0.5rem; }
  .hero div button { width:100%; }
  nav a { font-size:0.9rem; }
}


/* ===================== CARROUSEL ===================== */
.featured { padding:2rem 1rem; }
.featured h2 { margin-bottom:1rem; font-size:1.5rem; color: gold; text-align:center; }
.carousel {
  display:flex; gap:1rem; overflow-x:auto; scroll-snap-type:x mandatory; padding-bottom:1rem;
}
.carousel::-webkit-scrollbar { display:none; }
.music-card {
  flex:0 0 auto; background:#222; border-radius:15px; width:180px; scroll-snap-align:start;
  text-align:center; padding:1rem; transition: transform 0.2s;
}
.music-card img, .music-card video { width:100%; height:150px; border-radius:10px; object-fit:cover; margin-bottom:0.5rem; }
.music-card p { margin:0.5rem 0; font-weight:bold; }
.music-card button {
  padding:0.3rem 0.6rem; border:none; border-radius:10px; background-color: gold; color:black; cursor:pointer; transition:0.2s;
}
.music-card button:hover { background-color: orange; }
.music-card:hover { transform:scale(1.05); background:#333; }

/* ===================== CATEGORIES ===================== */
.categories { padding:2rem 1rem; display:grid; grid-template-columns:repeat(auto-fit, minmax(200px,1fr)); gap:1.5rem; }
.cat-card { background:#222; padding:1.5rem; border-radius:15px; text-align:center; transition:transform 0.2s; font-size:1.2rem; cursor:pointer; }
.cat-card:hover { transform:scale(1.05); background:#333; }

/* ===================== FOOTER ===================== */
footer { text-align:center; padding:1rem; background:#000; margin-top:2rem; font-size:0.9rem; }

/* ===================== LECTEUR CENTRAL ===================== */
#audio-player {
  position:fixed; bottom:0; left:0; width:100%; background:#222; color:white;
  display:flex; align-items:center; justify-content:space-between; padding:0.5rem 1rem; z-index:10000;
}
#audio-player #track-title { flex:2; }
#audio-player button { background:none; border:none; color:white; font-size:1.2rem; cursor:pointer; margin:0 0.3rem; }
#audio-player input[type=range] { flex:3; margin:0 1rem; }

/* ===================== RESPONSIVE ===================== */
@media(max-width:768px){
  nav { display:none; flex-direction:column; background:#000; position:absolute; top:60px; right:0; width:200px; padding:1rem; }
  nav.show{ display:flex; }
  .menu-toggle{ display:block; color:gold; }
  .hero h1{ font-size:1.5rem; }
  .hero button{ font-size:0.9rem; padding:0.6rem 1.2rem; }
  .music-card{ width:140px; }
  .music-card img, .music-card video{ height:120px; }
}
</style>
</head>
<body>

<!-- HEADER -->
<header>
  <div class="logo">HounMusic</div>
  <div class="menu-toggle" onclick="toggleMenu()">☰</div>
  <nav id="menu">
    <a href="#">Accueil</a>
    <a href="#">Explorer</a>
    <a href="login_utilisateur.php">Connexion </a>
    <a href="inscription_utilisateur.php">Inscription </a>
    <a href="login_artiste.php" style="color:gold;">Connexion Artiste</a>
    <a href="inscription_artiste.php" style="color:gold;">Inscription Artiste</a>
  </nav>
</header>

<!-- HERO -->
<section class="hero">
  <h1>Découvrez l’âme de la musique vodoun</h1>
  <div>
    <button onclick="window.location.href='explorer.php'">Explorer</button>
    <button onclick="window.location.href='login_utilisateur.php'">Connexion</button>
    <button onclick="window.location.href='inscription_artiste.php'" style="background:gold; color:black;">Inscription Artiste</button>
    <button onclick="window.location.href='login_artiste.php'" style="background:orange; color:black;">Connexion Artiste</button>
  </div>
</section>


<!-- CARROUSEL -->
<section class="featured">
<h2>🎶 À la une</h2>
<div class="carousel">
<?php while($row = $musique->fetch_assoc()): ?>
  <div class="music-card">
    <img src="<?= $row['pochette'] ?>" alt="<?= htmlspecialchars($row['titre']) ?>">
    <p><?= htmlspecialchars($row['titre']) ?></p>
    <?php if($row['type']==='audio'): ?>
      <audio id="media<?= $row['id_music'] ?>" src="<?= $row['fichier_audio'] ?>"></audio>
    <?php else: ?>
      <video id="media<?= $row['id_music'] ?>" src="<?= $row['fichier_video'] ?>" style="display:block;"></video>
    <?php endif; ?>
    <button onclick="toggleMedia('media<?= $row['id_music'] ?>')">▶️ Play</button>
  </div>
<?php endwhile; ?>
</div>
</section>

<!-- CATEGORIES -->
<section class="categories">
  <div class="cat-card">🎤 Chants rituels</div>
  <div class="cat-card">🥁 Tambours vodoun</div>
  <div class="cat-card">🎼 Vodoun moderne</div>
</section>

<!-- FOOTER -->
<footer>
  © 2025 HounMusic - Tous droits réservés
</footer>

<!-- LECTEUR CENTRAL -->
<div id="audio-player">
  <div id="track-title">Aucune musique</div>
  <div>
    <button onclick="prevTrack()">⏮</button>
    <button onclick="toggleCentralPlay()">▶️</button>
    <button onclick="nextTrack()">⏭</button>
  </div>
  <input type="range" id="player-progress" value="0" min="0" max="100" step="0.1">
  <audio id="central-audio"></audio>
  <video id="central-video" style="display:none;"></video>
</div>

<script>
// MENU TOGGLE
function toggleMenu(){ document.getElementById("menu").classList.toggle("show"); }

// MEDIA CARROUSEL
function toggleMedia(id){
  let elem=document.getElementById(id);
  if(elem.paused) elem.play(); else elem.pause();
}

// LECTEUR CENTRAL
let centralAudio=document.getElementById('central-audio');
let centralVideo=document.getElementById('central-video');
let playButton=document.querySelector('#audio-player button:nth-child(2)');
let trackTitle=document.getElementById('track-title');
let progressBar=document.getElementById('player-progress');

let tracks=[], currentTrackIndex=0;
document.querySelectorAll('.music-card').forEach(card=>{
  let type=card.querySelector('audio')?'audio':'video';
  let src=type==='audio'?card.querySelector('audio').src:card.querySelector('video').src;
  tracks.push({title:card.querySelector('p').textContent, src:src, type:type});

  card.querySelector('button').addEventListener('click',()=>{
    currentTrackIndex=Array.from(card.parentNode.children).indexOf(card);
    loadCentralTrack(currentTrackIndex);
    if(type==='audio') centralAudio.play(); else centralVideo.play();
    updateCentralPlayButton();
  });
});

function loadCentralTrack(index){
  let track=tracks[index];
  trackTitle.textContent=track.title;
  if(track.type==='audio'){
    centralVideo.style.display='none'; centralVideo.pause();
    centralAudio.style.display='block'; centralAudio.src=track.src; centralAudio.currentTime=0;
  } else{
    centralAudio.style.display='none'; centralAudio.pause();
    centralVideo.style.display='block'; centralVideo.src=track.src; centralVideo.currentTime=0;
  }
}

function toggleCentralPlay(){
  let track=tracks[currentTrackIndex];
  if(track.type==='audio'){ centralAudio.paused?centralAudio.play():centralAudio.pause(); }
  else{ centralVideo.paused?centralVideo.play():centralVideo.pause(); }
  updateCentralPlayButton();
}

function updateCentralPlayButton(){
  let track=tracks[currentTrackIndex];
  playButton.textContent=(track.type==='audio'?centralAudio.paused:centralVideo.paused)?'▶️':'⏸';
}

// PROGRESS BAR
centralAudio.addEventListener('timeupdate', ()=>{ if(centralAudio.duration) progressBar.value=(centralAudio.currentTime/centralAudio.duration)*100; });
centralVideo.addEventListener('timeupdate', ()=>{ if(centralVideo.duration) progressBar.value=(centralVideo.currentTime/centralVideo.duration)*100; });
progressBar.addEventListener('input', ()=>{
  let track=tracks[currentTrackIndex]; let val=progressBar.value/100;
  if(track.type==='audio' && centralAudio.duration) centralAudio.currentTime=val*centralAudio.duration;
  else if(track.type==='video' && centralVideo.duration) centralVideo.currentTime=val*centralVideo.duration;
});

// NEXT / PREV
function nextTrack(){ currentTrackIndex=(currentTrackIndex+1)%tracks.length; loadCentralTrack(currentTrackIndex); toggleCentralPlay(); }
function prevTrack(){ currentTrackIndex=(currentTrackIndex-1+tracks.length)%tracks.length; loadCentralTrack(currentTrackIndex); toggleCentralPlay(); }
</script>
</body>
</html>
