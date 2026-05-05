<?php
$db_name = 'mysql:host=localhost;dbname=blog_db;charset=utf8mb4';
$user_name = 'root';
$user_password = 'root123';
try{
   $conn = new PDO($db_name, $user_name, $user_password);
   $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}catch(PDOException $e){
   die('Database connection failed: '.$e->getMessage());
}
?>