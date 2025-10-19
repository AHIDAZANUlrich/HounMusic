<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Inscription</title>
</head>
<body>
<h2>Créer un compte</h2>
<form method="POST" action="/register">
    @csrf
    <input type="text" name="name" placeholder="Nom" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Mot de passe" required><br>
    <input type="password" name="password_confirmation" placeholder="Confirmer le mot de passe" required><br>

    <label>Rôle :</label>
    <select name="role" required>
        <option value="utilisateur">Utilisateur</option>
        <option value="artiste">Artiste</option>
        <option value="admin">Admin</option>
    </select><br><br>

    <button type="submit">S'inscrire</button>
</form>

<p>Déjà inscrit ? <a href="/login">Se connecter</a></p>
</body>
</html>
