<?php
$u=Auth::user(); if($u['role']!=='creator'){ exit; }
$db=Database::connect();
$t=$_POST['title']; $r=floatval($_POST['reward']);
$db->prepare("INSERT INTO campaigns(creator_id,title,reward,total_budget,max_users,campaign_code) VALUES(?,?,?,?,?,?)")
->execute([$u['id'],$t,$r,1000,100,strtoupper(substr(md5(uniqid()),0,6))]);
header('Location:?page=dashboard');
