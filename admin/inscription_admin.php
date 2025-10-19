<?php
session_start();
require_once 'inclure/config.php';

$message = "";

// Clé secrète pour sécuriser l'inscription admin
$secret_key = "HounMusicAdmin2025"; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $key = trim($_POST['secret']);
    $role = "admin";

    if ($key !== $secret_key) {
        $message = "❌ Clé d'accès incorrecte. Vous ne pouvez pas créer un compte admin.";
    } else {
        // Vérification email unique
        $check = $conn->prepare("SELECT id FROM users WHERE email=?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "⚠️ Cet email est déjà utilisé.";
        } else {
            $stmt = $conn->prepare("INSERT INTO users (nom, email, password, role, created_at) VALUES (?, ?, ?, ?, NOW())");
            $stmt->bind_param("ssss", $nom, $email, $password, $role);
            if ($stmt->execute()) {
                $message = "✅ Compte admin créé avec succès. Vous pouvez vous connecter.";
            } else {
                $message = "❌ Erreur : " . $stmt->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Inscription Admin - HounMusic</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background:#111; color:white;
      display:flex; justify-content:center; align-items:center;
      height:100vh; margin:0;
    }
    .container {
      background:#222; padding:2rem; border-radius:15px;
      width:100%; max-width:500px;
      box-shadow:0 0 15px rgba(0,0,0,0.6);
    }
    h1 { color:orange; text-align:center; margin-bottom:1rem; }
    .msg { text-align:center; margin-bottom:1rem; font-weight:bold; color:orange; }
    form label { display:block; margin-top:1rem; font-weight:bold; }
    input {
      width:100%; padding:0.7rem; margin-top:0.4rem;
      border:none; border-radius:8px;
    }
    button {
      margin-top:1.2rem; padding:0.8rem; width:100%;
      background:orange; border:none; color:black;
      font-weight:bold; border-radius:10px; cursor:pointer;
    }
    button:hover { background:darkorange; color:white; }
    p { text-align:center; margin-top:1rem; }
    a { color:orange; text-decoration:none; font-weight:bold; }
    a:hover { text-decoration:underline; }
  </style>
</head>
<body>

<div class="container">
  <h1>🔑 Inscription Admin</h1>

  <div class="msg"><?= $message ?></div>

  <form action="" method="POST">
    <label for="nom">Nom complet :</label>
    <input type="text" name="nom" id="nom" required>

    <label for="email">Email :</label>
    <input type="email" name="email" id="email" required>

    <label for="password">Mot de passe :</label>
    <input type="password" name="password" id="password" required>

    <label for="secret">Clé d’accès secrète :</label>
    <input type="text" name="secret" id="secret" placeholder="Code secret admin" required>

    <button type="submit">Créer un compte Admin</button>
  </form>

  <p>Déjà admin ? <a href="login_admin.php">Connectez-vous</a></p>
</div>

</body>
</html>
