<?php
session_start();
require_once '../inclure/config.php';

// Vérifier que l'admin est connecté
if(!isset($_SESSION['admin_id'])){
    header("Location: login_admin.php");
    exit();
}

// Actions valider / supprimer
if(isset($_GET['valider'])){
    $id = intval($_GET['valider']);
    $conn->query("UPDATE musique SET admin_valide=1 WHERE id_music=$id");
    header("Location: dashboard.php");
    exit();
}

if(isset($_GET['supprimer'])){
    $id = intval($_GET['supprimer']);
    $conn->query("DELETE FROM musique WHERE id_music=$id");
    header("Location: dashboard.php");
    exit();
}

// Récupérer toutes les musiques par date et heure décroissante
$musique = $conn->query("SELECT m.*, u.nom AS artiste_nom 
                        FROM musique m 
                        LEFT JOIN users u ON m.artiste=u.id 
                        ORDER BY date_ajout DESC");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin - HounMusic</title>
<style>
body { font-family: Arial, sans-serif; background:#111; color:white; padding:2rem; }
h1 { color: gold; text-align:center; }
table { width:100%; border-collapse: collapse; margin-top:2rem; }
th, td { border:1px solid #333; padding:0.6rem; text-align:center; }
th { background:#222; }
tr:nth-child(even) { background:#1a1a1a; }
button { padding:0.3rem 0.6rem; border:none; border-radius:5px; cursor:pointer; color:black; }
.valider { background:lime; }
.valider:hover { background:green; }
.supprimer { background:red; }
.supprimer:hover { background:darkred; }
a { color:white; text-decoration:none; }
</style>
</head>
<body>

<h1>📋 Dashboard Admin - HounMusic</h1>

<table>
<tr>
    <th>ID</th>
    <th>Titre</th>
    <th>Artiste</th>
    <th>Type</th>
    <th>Pochette</th>
    <th>Date & Heure</th>
    <th>Validée</th>
    <th>Actions</th>
</tr>

<?php while($row = $musique->fetch_assoc()): ?>
<tr>
    <td><?= $row['id_music'] ?></td>
    <td><?= htmlspecialchars($row['titre']) ?></td>
    <td><?= htmlspecialchars($row['artiste_nom']) ?></td>
    <td><?= $row['type'] ?></td>
    <td>
        <?php if($row['pochette']): ?>
            <img src="../<?= $row['pochette'] ?>" alt="pochette" style="width:50px; height:50px; object-fit:cover; border-radius:5px;">
        <?php endif; ?>
    </td>
    <td><?= $row['date_ajout'] ?></td>
    <td><?= $row['admin_valide'] ? '✅' : '❌' ?></td>
    <td>
        <?php if(!$row['admin_valide']): ?>
            <a href="?valider=<?= $row['id_music'] ?>"><button class="valider">Valider</button></a>
        <?php endif; ?>
        <a href="?supprimer=<?= $row['id_music'] ?>"><button class="supprimer">Supprimer</button></a>
    </td>
</tr>
<?php endwhile; ?>

</table>

<p style="text-align:center; margin-top:1rem;">
    <a href="logout_admin.php">🔒 Déconnexion</a>
</p>

</body>
</html>
