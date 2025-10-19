<?php
session_start();
require_once 'inclure/config.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $biographie = !empty($_POST['biographie']) ? trim($_POST['biographie']) : null;
    $role = "artiste";

    // Vérification email unique
    $check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $message = "⚠️ Cet email est déjà utilisé.";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (nom, email, password, role, biographie, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("sssss", $nom, $email, $password, $role, $biographie);
        if ($stmt->execute()) {
            $message = "✅ Inscription réussie ! Vous pouvez vous connecter.";
        } else {
            $message = "❌ Erreur : " . $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Inscription Artiste - HounMusic</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #111;
      color: white;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh; /* occupe toute la hauteur écran */
      margin: 0;
    }

    .container {
      background: #222;
      padding: 2rem;
      border-radius: 15px;
      width: 100%;
      max-width: 500px;
      box-shadow: 0 0 15px rgba(0,0,0,0.6);
    }

    h1 {
      color: lime;
      text-align: center;
      margin-bottom: 1rem;
    }

    .msg {
      text-align: center;
      margin-bottom: 1rem;
      font-weight: bold;
      color: orange;
    }

    form label {
      font-weight: bold;
      margin-top: 1rem;
      display: block;
    }

    input, textarea {
      display: block;
      width: 100%;
      padding: 0.6rem;
      margin-top: 0.5rem;
      border-radius: 8px;
      border: none;
      font-size: 1rem;
    }

    button {
      margin-top: 1.2rem;
      padding: 0.7rem 1.2rem;
      background: lime;
      border: none;
      color: black;
      font-weight: bold;
      cursor: pointer;
      border-radius: 10px;
      width: 100%;
    }

    button:hover {
      background: green;
      color: white;
    }

    p {
      text-align: center;
      margin-top: 1rem;
    }

    a {
      color: lime;
      text-decoration: none;
      font-weight: bold;
    }

    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="container">
  <h1>🎤 Inscription Artiste</h1>

  <div class="msg"><?= $message ?></div>

  <form action="" method="POST">
    <label for="nom">Nom d’artiste :</label>
    <input type="text" name="nom" id="nom" required>

    <label for="email">Email :</label>
    <input type="email" name="email" id="email" required>

    <label for="password">Mot de passe :</label>
    <input type="password" name="password" id="password" required>

    <label for="biographie">Biographie (facultatif) :</label>
    <textarea name="biographie" id="biographie" rows="4" placeholder="Présentez-vous..."></textarea>

    <button type="submit">S’inscrire</button>
  </form>

  <p>
    Déjà un compte ? <a href="login_artiste.php">Connectez-vous</a>
  </p>
</div>

</body>
</html>
