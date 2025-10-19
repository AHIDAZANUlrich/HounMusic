<?php
session_start();
require_once 'inclure/config.php';

// Vérifier si l'admin est connecté
if(!isset($_SESSION['admin_id'])){
    header("Location: login_admin.php");
    exit();
}

// Validation ou suppression
if(isset($_GET['action']) && isset($_GET['id'])){
    $id = intval($_GET['id']);
    if($_GET['action'] === 'valider'){
        $conn->query("UPDATE musique SET valide=1 WHERE id_music=$id");
    } elseif($_GET['action'] === 'supprimer'){
        // Supprimer fichiers physique si existants
        $res = $conn->query("SELECT fichier_audio, fichier_video, pochette FROM musique WHERE id_music=$id")->fetch_assoc();
        if($res['fichier_audio'] && file_exists($res['fichier_audio'])) unlink($res['fichier_audio']);
        if($res['fichier_video'] && file_exists($res['fichier_video'])) unlink($res['fichier_video']);
        if($res['pochette'] && file_exists($res['pochette'])) unlink($res['pochette']);
        $conn->query("DELETE FROM musique WHERE id_music=$id");
    }
}

// Filtrage par date
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

$where = [];
if($start_date) $where[] = "date_ajout >= '$start_date 00:00:00'";
if($end_date) $where[] = "date_ajout <= '$end_date 23:59:59'";
$where_sql = $where ? "WHERE ".implode(" AND ", $where) : "";

// Récupérer toutes les musiques
$musique = $conn->query("SELECT * FROM musique $where_sql ORDER BY date_ajout DESC");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>HounMusic - Admin Musiques</title>
<style>
body { font-family: Arial, sans-serif; margin:0; padding:1rem; background:#111; color:#fff; }
table { width:100%; border-collapse: collapse; margin-top:1rem; }
th, td { padding:0.5rem; border:1px solid #444; text-align:left; }
th { background:gold; color:#000; }
tr:nth-child(even){ background:#222; }
tr:nth-child(odd){ background:#1a1a1a; }
a.button { padding:0.3rem 0.6rem; border-radius:5px; text-decoration:none; color:black; background:gold; margin-right:0.3rem; }
a.button:hover { background:orange; }
form { margin-bottom:1rem; display:flex; gap:0.5rem; flex-wrap:wrap; }
form input { padding:0.3rem; border-radius:5px; border:none; }
form button { padding:0.3rem 0.6rem; border-radius:5px; border:none; background:gold; color:black; cursor:pointer; }
form button:hover { background:orange; }
</style>
</head>
<body>

<h1>Admin - Gestion des Musiques</h1>

<!-- Formulaire de filtrage par date -->
<form method="GET">
    <label>Début: <input type="date" name="start_date" value="<?= htmlspecialchars($start_date) ?>"></label>
    <label>Fin: <input type="date" name="end_date" value="<?= htmlspecialchars($end_date) ?>"></label>
    <button type="submit">Filtrer</button>
</form>

<table>
    <tr>
        <th>ID</th>
        <th>Artiste</th>
        <th>Titre</th>
        <th>Type</th>
        <th>Date et Heure</th>
        <th>Validé</th>
        <th>Actions</th>
    </tr>
    <?php while($row = $musique->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id_music'] ?></td>
        <td><?= htmlspecialchars($row['artiste']) ?></td>
        <td><?= htmlspecialchars($row['titre']) ?></td>
        <td><?= $row['type'] ?></td>
        <td><?= $row['date_ajout'] ?></td>
        <td><?= $row['valide'] ? 'Oui' : 'Non' ?></td>
        <td>
            <?php if(!$row['valide']): ?>
                <a href="?action=valider&id=<?= $row['id_music'] ?>" class="button">Valider</a>
            <?php endif; ?>
            <a href="?action=supprimer&id=<?= $row['id_music'] ?>" class="button" onclick="return confirm('Supprimer cette musique ?');">Supprimer</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
