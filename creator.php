<?php
$u=Auth::user(); if($u['role']!=='creator'){ echo 'Not allowed'; exit; }
?>
<!doctype html><html><head>
<link rel="stylesheet" href="/snk-lifafa-final/public/assets/css/ui.css">

</head><body>
<div class="container fade-in">

<div class="card">
<h2>Create Lifafa</h2>
<form method="post" action="?page=create-campaign">
<input name="title" placeholder="Campaign title" required>
<input name="reward" placeholder="Reward per user" required>
<button class="btn">Create</button>
</form>
</div>
</div></body></html>
