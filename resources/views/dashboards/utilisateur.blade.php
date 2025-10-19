<h1>Bienvenue Utilisateur {{ Auth::user()->name }}</h1>
<form method="POST" action="/logout">@csrf<button type="submit">Se déconnecter</button></form>
