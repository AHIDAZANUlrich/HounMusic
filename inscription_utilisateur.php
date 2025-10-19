<?php
session_start();
require_once 'inclure/config.php';

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    // Vérifier si les mots de passe correspondent
    if ($password !== $confirm) {
        $error = "Les mots de passe ne correspondent pas.";
    } else {
        // Vérifier si l'email existe déjà
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = "Cet email est déjà utilisé.";
        } else {
            // Hacher le mot de passe
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insertion dans la table users
            $stmt = $conn->prepare("INSERT INTO users (nom, email, password, role, created_at) VALUES (?, ?, ?, 'utilisateur', NOW())");
            $stmt->bind_param("sss", $nom, $email, $hashedPassword);

            if ($stmt->execute()) {
                $success = "Inscription réussie 🎉 Vous pouvez maintenant vous connecter.";
            } else {
                $error = "Erreur lors de l'inscription. Réessayez.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inscription - Utilisateur</title>
  <style>
    body { font-family: Arial, sans-serif; background:#111; color:white; display:flex; justify-content:center; align-items:center; height:100vh; }
    .register-box {
      background:#222; padding:2rem; border-radius:15px; width:100%; max-width:400px; text-align:center;
    }
    .register-box h2 { margin-bottom:1.5rem; color:gold; }
    .register-box input {
      width:100%; padding:0.8rem; margin:0.5rem 0; border:none; border-radius:10px;
    }
    .register-box button {
      width:100%; padding:0.8rem; margin-top:1rem; background:gold; color:black; border:none; border-radius:10px; cursor:pointer;
    }
    .register-box button:hover { background:orange; }
    .error { color:red; margin-top:1rem; }
    .success { color:lightgreen; margin-top:1rem; }
    a { color:gold; text-decoration:none; }
  </style>
</head>
<body>

<div class="register-box">
  <h2>Créer un compte</h2>
  <form method="POST">
    <input type="text" name="nom" placeholder="Nom complet" required>
    <input type="email" name="email" placeholder="Votre email" required>
    <input type="password" name="password" placeholder="Mot de passe" required>
    <input type="password" name="confirm" placeholder="Confirmer le mot de passe" required>
    <button type="submit">S'inscrire</button>
  </form>

  <?php if($error): ?>
    <p class="error"><?= $error ?></p>
  <?php endif; ?>
  <?php if($success): ?>
    <p class="success"><?= $success ?> <a href="login_utilisateur.php">Connexion</a></p>
  <?php endif; ?>

  <p style="margin-top:1rem;">Déjà inscrit ? <a href="login_utilisateur.php">Connectez-vous</a></p>
</div>

</body>
</html>
