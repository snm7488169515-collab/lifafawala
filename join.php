<?php
$db=Database::connect();
$id=intval($_GET['id']);
$c=$db->prepare("SELECT * FROM campaigns WHERE id=?");
$c->execute([$id]); $c=$c->fetch();
?>
<!doctype html><html><head>
<link rel="stylesheet" href="/snk-lifafa-final/public/assets/css/ui.css">
</head><body>
<div class="container">
<div class="card">
<h2><?= htmlspecialchars($c['title']) ?></h2>
<p>Complete tasks then claim.</p>
<a class="btn" href="?page=claim&id=<?= $c['id'] ?>">Claim Reward</a>
</div></div></body></html>
