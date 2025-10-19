<?php
session_start();
require_once '../inclure/config.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password FROM users WHERE email=? AND role='admin'");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id, $hashed_password);
    
    if($stmt->num_rows > 0){
        $stmt->fetch();
        if(password_verify($password, $hashed_password)){
            $_SESSION['admin_id'] = $id;
            header("Location: admin/dashboard.php");
            exit();
        } else {
            $message = "⚠️ Mot de passe incorrect.";
        }
    } else {
        $message = "⚠️ Aucun admin trouvé avec cet email.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Connexion Admin - HounMusic</title>
<style>
body { font-family: Arial, sans-serif; background:#111; color:white; padding:2rem; }
h1 { color: gold; text-align:center; }
form { background:#222; padding:2rem; border-radius:15px; max-width:400px; margin:auto; }
input { display:block; width:100%; padding:0.6rem; margin:0.8rem 0; border-radius:8px; border:none; }
button { padding:0.7rem 1.2rem; background:gold; border:none; color:black; font-weight:bold; cursor:pointer; border-radius:10px; }
button:hover { background:orange; }
.msg { text-align:center; margin-bottom:1rem; color: red; }
a { color:gold; text-decoration:none; }
</style>
</head>
<body>

<h1>🔑 Connexion Admin</h1>

<div class="msg"><?= $message ?></div>

<form action="" method="POST">
    <label for="email">Email :</label>
    <input type="email" name="email" id="email" required>

    <label for="password">Mot de passe :</label>
    <input type="password" name="password" id="password" required>

    <button type="submit">Se connecter</button>
</form>

<p style="text-align:center; margin-top:1rem;">
    Retour à <a href="index.php">l’accueil</a>
</p>

</body>
</html>
