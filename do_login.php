<?php
$db=Database::connect();
$e=$_POST['email']??''; $p=$_POST['password']??'';
$q=$db->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
$q->execute([$e]);
$u=$q->fetch();
if($u && password_verify($p,$u['password'])){
 Auth::login($u);
 header('Location:?page=dashboard');
}else{
 echo "Invalid login";
}
