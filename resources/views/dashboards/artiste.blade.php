<h1>Bienvenue Artiste {{ Auth::user()->name }}</h1>
<form method="POST" action="/logout">@csrf<button type="submit">Se déconnecter</button></form>
