<?php
$db=Database::connect();
$u=Auth::user(); $id=intval($_GET['id']);
$db->prepare("INSERT IGNORE INTO campaign_participants(campaign_id,user_id,status,reward_given) VALUES(?,?, 'completed',1)")
->execute([$id,$u['id']]);
echo "Reward claimed (demo). <a href='?page=dashboard'>Back</a>";
