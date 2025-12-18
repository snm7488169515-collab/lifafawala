<?php
class Auth{
 static function check(){return isset($_SESSION['user']);}
 static function user(){return $_SESSION['user']??null;}
 static function login($u){$_SESSION['user']=$u;}
 static function logout(){session_destroy();}
 static function require(){ if(!self::check()){ header('Location:?page=login'); exit; } }
}
