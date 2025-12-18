<?php
session_start();
$app=require __DIR__.'/../config/app.php';
require __DIR__.'/../core/Database.php';
require __DIR__.'/../core/Auth.php';

$page=$_GET['page']??'login';

switch($page){
 case 'login': require '../app/login.php'; break;
 case 'do-login': require '../app/do_login.php'; break;
 case 'dashboard': Auth::require(); require '../app/dashboard.php'; break;
 case 'creator': Auth::require(); require '../app/creator.php'; break;
 case 'create-campaign': Auth::require(); require '../app/create_campaign.php'; break;
 case 'join': Auth::require(); require '../app/join.php'; break;
 case 'claim': Auth::require(); require '../app/claim.php'; break;
 case 'admin': Auth::require(); require '../app/admin.php'; break;
 case 'logout': Auth::logout(); header('Location:?page=login'); break;
 default: echo '404';
}
