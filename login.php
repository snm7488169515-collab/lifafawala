<!doctype html><html><head>
<title><?= $app['app_name'] ?> Login</title>
<link rel="stylesheet" href="/snk-lifafa-final/public/assets/css/ui.css">

</head><body>
<div class="container fade-in">

<div class="card">
<h1><?= $app['app_name'] ?></h1>
<form method="post" action="?page=do-login">
<input name="email" placeholder="Email" required>
<input name="password" type="password" placeholder="Password" required>
<button class="btn">Login</button>
</form>
</div></div></body></html>
