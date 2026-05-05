<?php
include '../components/connect.php';
session_start();
$admin_id = $_SESSION['admin_id'] ?? '';
if(!$admin_id){
   header('location:admin_login.php');
   exit;
}
if(isset($_GET['id'])){
   $delete = $conn->prepare("DELETE FROM blog WHERE id = ?");
   $delete->execute([$_GET['id']]);
}
header('location:view_posts.php');
exit;
?>
