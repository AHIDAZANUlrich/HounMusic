<?php
session_start();
require_once 'inclure/config.php';

$error = '';

if(isset($_POST['email'], $_POST['password'])){
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $res = $conn->query("SELECT * FROM users WHERE email='$email' AND role='utilisateur' LIMIT 1");
    if($res->num_rows){
        $user = $res->fetch_assoc();
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nom'] = $user['nom'];
            header("Location: utilisateur_dashboard.php");
            exit();
        } else {
            $error = "Mot de passe incorrect.";
        }
    } else {
        $error = "Aucun compte utilisateur trouvé avec cet email.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion Utilisateur - HounMusic</title>
  <style>
    body { font-family: Arial, sans-serif; background:#111; color:white; display:flex; justify-content:center; align-items:center; height:100vh; }
    .login-box {
      background:#222; padding:2rem; border-radius:15px; width:100%; max-width:400px; text-align:center;
    }
    .login-box h2 { margin-bottom:1.5rem; color:gold; }
    .login-box input {
      width:100%; padding:0.8rem; margin:0.5rem 0; border:none; border-radius:10px;
    }
    .login-box button {
      width:100%; padding:0.8rem; margin-top:1rem; background:gold; color:black; border:none; border-radius:10px; cursor:pointer;
    }
    .login-box button:hover { background:orange; }
    .error { color:red; margin-top:1rem; }
    a { color:gold; text-decoration:none; }
  </style>
</head>
<body>

<div class="login-box">
  <h2>Connexion</h2>
  <form method="POST">
    <input type="email" name="email" placeholder="Votre email" required>
    <input type="password" name="password" placeholder="Mot de passe" required>
    <button type="submit">Se connecter</button>
  </form>
  <?php if($error): ?>
    <p class="error"><?= $error ?></p>
  <?php endif; ?>
  <p style="margin-top:1rem;">Pas encore de compte ? <a href="inscription_utilisateur.php">Inscrivez-vous</a></p>
</div>

</body>
</html>
