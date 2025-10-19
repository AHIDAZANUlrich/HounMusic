<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Connexion</title>
</head>
<body>
<h2>Connexion</h2>

@if($errors->any())
  <p style="color:red;">{{ $errors->first() }}</p>
@endif

<form method="POST" action="/login">
    @csrf
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Mot de passe" required><br>
    <button type="submit">Se connecter</button>
</form>

<p>Pas encore de compte ? <a href="/register">Créer un compte</a></p>
</body>
</html>
