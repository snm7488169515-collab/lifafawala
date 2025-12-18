<?php
$u=Auth::user(); ?>
<!doctype html><html><head>
<link rel="stylesheet" href="/snk-lifafa-final/public/assets/css/ui.css">

</head><body>
<div class="container fade-in">

<div class="nav">
<a href="?page=dashboard">Dashboard</a>
<?php if($u['role']==='creator'): ?><a href="?page=creator">Creator</a><?php endif; ?>
<?php if($u['role']==='admin'): ?><a href="?page=admin">Admin</a><?php endif; ?>
<a href="?page=logout">Logout</a>
</div>
<div class="card">
<h2>Welcome <?= htmlspecialchars($u['name']) ?></h2>
<p>Role: <?= $u['role'] ?></p>
</div>
<?php
$db=Database::connect();
$rows=$db->query("SELECT * FROM campaigns ORDER BY id DESC")->fetchAll();
foreach($rows as $c): ?>
<div class="card">
<h3><?= htmlspecialchars($c['title']) ?></h3>
<p>Reward: <?= $app['currency'] ?><?= $c['reward'] ?></p>
<a class="btn" href="?page=join&id=<?= $c['id'] ?>">Join</a>
</div>
<?php endforeach; ?>
</div></body></html>
