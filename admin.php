<?php
$u=Auth::user(); if($u['role']!=='admin'){ exit; }
$db=Database::connect();
$cnt=$db->query("SELECT COUNT(*) c FROM campaigns")->fetch()['c'];
?>
<!doctype html><html><head>
<link rel="stylesheet" href="/snk-lifafa-final/public/assets/css/ui.css">

</head><body>
<div class="container fade-in">

<div class="card">
<h2>Admin Dashboard</h2>
<p>Total campaigns: <?= $cnt ?></p>
</div></div></body></html>
