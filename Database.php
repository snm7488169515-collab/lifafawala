<?php
class Database{
 static $db;
 static function connect(){
  if(!self::$db){
   $c=require __DIR__.'/../config/database.php';
   self::$db=new PDO(
    "mysql:host={$c['host']};dbname={$c['dbname']};charset=utf8",
    $c['user'],$c['pass'],
    [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]
   );
  }
  return self::$db;
 }
}
