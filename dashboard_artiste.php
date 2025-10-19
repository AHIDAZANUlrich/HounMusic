<?php
session_start();
require_once 'inclure/config.php';

// Vérifier si l'artiste est connecté
if (!isset($_SESSION['artiste_id'])) {
    header("Location: login_artiste.php");
    exit();
}

$artiste_id = $_SESSION['artiste_id'];
$message = "";

// Traitement du formulaire d'upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre']);
    $type = $_POST['type'];

    // Gestion de la pochette
    $pochette = null;
    if (isset($_FILES['pochette']) && $_FILES['pochette']['error'] === 0) {
        $ext = pathinfo($_FILES['pochette']['name'], PATHINFO_EXTENSION);
        $pochette = 'pochettes/' . uniqid() . '.' . $ext;
       move_uploaded_file($_FILES['pochette']['tmp_name'], $pochette);
    }

    // Gestion du fichier audio/vidéo
    $fichier = null;
    if ($type === 'audio' && isset($_FILES['fichier_audio'])) {
        $ext = pathinfo($_FILES['fichier_audio']['name'], PATHINFO_EXTENSION);
        $fichier = 'audio/' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['fichier_audio']['tmp_name'], '../' . $fichier);
    } elseif ($type === 'video' && isset($_FILES['fichier_video'])) {
        $ext = pathinfo($_FILES['fichier_video']['name'], PATHINFO_EXTENSION);
        $fichier = 'video/' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['fichier_video']['tmp_name'], '../' . $fichier);
    }

    // Insertion dans la base
    $stmt = $conn->prepare("INSERT INTO musique (titre, artiste, pochette, fichier_audio, fichier_video, type, date_ajout, valide) VALUES (?, ?, ?, ?, ?, ?, NOW(), 1)");
    $stmt->bind_param("ssssss", $titre, $_SESSION['artiste_nom'], $pochette, ($type==='audio'?$fichier:null), ($type==='video'?$fichier:null), $type);
    if($stmt->execute()){
        $message = "✅ Musique ajoutée avec succès !";
    } else {
        $message = "❌ Erreur : ".$stmt->error;
    }
}

// Récupérer les musiques de l'artiste
$musique = $conn->prepare("SELECT * FROM musique WHERE artiste=? ORDER BY date_ajout DESC");
$musique->bind_param("s", $_SESSION['artiste_nom']);
$musique->execute();
$result = $musique->get_result();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Artiste - HounMusic</title>
<style>
body { font-family: Arial, sans-serif; background:#111; color:white; padding:2rem; }
h1 { color:lime; text-align:center; margin-bottom:1rem; }
form { background:#222; padding:1.5rem; border-radius:15px; max-width:500px; margin:auto; margin-bottom:2rem; }
input, select { display:block; width:100%; padding:0.5rem; margin:0.5rem 0; border-radius:8px; border:none; }
button { padding:0.6rem 1.2rem; background:lime; border:none; color:black; font-weight:bold; cursor:pointer; border-radius:10px; }
button:hover { background:green; }
.msg { text-align:center; margin-bottom:1rem; }
.music-list { max-width:800px; margin:auto; }
.music-item { display:flex; align-items:center; gap:1rem; background:#222; padding:0.8rem; border-radius:10px; margin-bottom:0.5rem; }
.music-item img, .music-item video, .music-item audio { width:80px; height:80px; object-fit:cover; border-radius:8px; }
.music-item p { flex:1; margin:0; }
a.logout { color:red; text-decoration:none; margin-left:1rem; }
</style>
</head>
<body>

<h1>🎵 Dashboard Artiste</h1>
<p class="msg"><?= $message ?></p>

<form method="POST" enctype="multipart/form-data">
    <label for="titre">Titre :</label>
    <input type="text" name="titre" id="titre" required>

    <label for="type">Type :</label>
    <select name="type" id="type" required>
        <option value="audio">Audio</option>
        <option value="video">Vidéo</option>
    </select>

    <label for="pochette">Pochette :</label>
    <input type="file" name="pochette" id="pochette" accept="image/*">

    <label for="fichier_audio">Fichier audio :</label>
    <input type="file" name="fichier_audio" id="fichier_audio" accept="audio/*">

    <label for="fichier_video">Fichier vidéo :</label>
    <input type="file" name="fichier_video" id="fichier_video" accept="video/*">

    <button type="submit">Ajouter la musique</button>
</form>

<h2 style="text-align:center; margin-bottom:1rem;">Vos musiques</h2>
<div class="music-list">
<?php while($row = $result->fetch_assoc()): ?>
<div class="music-item">
    <p><?= htmlspecialchars($row['titre']) ?> (<?= $row['type'] ?>)</p>
    <?php if($row['type']==='audio'): ?>
        <audio controls src="<?= $row['fichier_audio'] ?>"></audio>
    <?php else: ?>
        <video controls src="../<?= $row['fichier_video'] ?>"></video>
    <?php endif; ?>
    <?php if($row['pochette']): ?>
        <img src="../<?= $row['pochette'] ?>" alt="Pochette">
    <?php endif; ?>
</div>
<?php endwhile; ?>
</div>

<p style="text-align:center; margin-top:2rem;">
    <a class="logout" href="logout_artiste.php">Déconnexion</a>
</p>
<script>
const typeSelect = document.getElementById('type');
const audioInput = document.getElementById('fichier_audio');
const videoInput = document.getElementById('fichier_video');

function toggleInputs() {
  if (typeSelect.value === 'audio') {
    audioInput.parentElement.style.display = 'block';
    videoInput.parentElement.style.display = 'none';
  } else {
    audioInput.parentElement.style.display = 'none';
    videoInput.parentElement.style.display = 'block';
  }
}
typeSelect.addEventListener('change', toggleInputs);
toggleInputs();
</script>

</body>
</html>
