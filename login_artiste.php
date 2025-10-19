<?php
session_start();
require_once 'inclure/config.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Vérification de l'artiste dans la base
    $stmt = $conn->prepare("SELECT id, nom, password FROM users WHERE email = ? AND role = 'artiste'");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        // ✅ Connexion réussie : on définit la session
        $_SESSION['artiste_id'] = $user['id'];
        $_SESSION['artiste_nom'] = $user['nom'];
        header("Location: dashboard_artiste.php");
        exit();
    } else {
        $error = "⚠️ Email ou mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion - Artiste</title>
<style>
body { font-family: Arial, sans-serif; background:#111; color:white; display:flex; justify-content:center; align-items:center; height:100vh; }
.login-box { background:#222; padding:2rem; border-radius:15px; width:100%; max-width:400px; text-align:center; }
.login-box h2 { margin-bottom:1.5rem; color:deepskyblue; }
.login-box input { width:100%; padding:0.8rem; margin:0.5rem 0; border:none; border-radius:10px; }
.login-box button { width:100%; padding:0.8rem; margin-top:1rem; background:deepskyblue; color:black; border:none; border-radius:10px; cursor:pointer; }
.login-box button:hover { background:dodgerblue; }
.error { color:red; margin-top:1rem; }
a { color:deepskyblue; text-decoration:none; }
</style>
</head>
<body>

<div class="login-box">
<h2>Connexion artiste</h2>
<form method="POST">
    <input type="email" name="email" placeholder="Votre email" required>
    <input type="password" name="password" placeholder="Mot de passe" required>
    <button type="submit">Se connecter</button>
</form>

<?php if($error): ?>
<p class="error"><?= $error ?></p>
<?php endif; ?>

<p style="margin-top:1rem;">Pas encore inscrit ? <a href="inscription_artiste.php">Créer un compte</a></p>
</div>

</body>
</html>
