<?php
include '../components/connect.php';
session_start();
$admin_id = $_SESSION['admin_id'] ?? '';
if(!$admin_id){
   header('location:admin_login.php');
   exit;
}

$total_posts = $conn->query("SELECT COUNT(*) FROM blog")->fetchColumn();
$active_posts = $conn->query("SELECT COUNT(*) FROM blog WHERE status='active'")->fetchColumn();
$pending_posts = $conn->query("SELECT COUNT(*) FROM blog WHERE status='pending'")->fetchColumn();
$rejected_posts = $conn->query("SELECT COUNT(*) FROM blog WHERE status='rejected'")->fetchColumn();
$total_users = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_comments = $conn->query("SELECT COUNT(*) FROM comments")->fetchColumn();
$total_questions = $conn->query("SELECT COUNT(*) FROM quora")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Admin Dashboard</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="../css/admin_style.css">
</head>
<body>
<?php include '../components/admin_header.php'; ?>

<section class="dashboard">
   <h1 class="heading">Dashboard</h1>

   <div class="box-container">
      <div class="box"><h3><?= $total_posts; ?></h3><p>total posts</p><a href="view_posts.php" class="btn">view posts</a></div>
      <div class="box"><h3><?= $active_posts; ?></h3><p>active posts</p><a href="../home.php" class="btn">view site</a></div>
      <div class="box"><h3><?= $pending_posts; ?></h3><p>pending approvals</p><a href="pending_posts.php" class="option-btn">review now</a></div>
      <div class="box"><h3><?= $rejected_posts; ?></h3><p>rejected posts</p><a href="view_posts.php?status=rejected" class="delete-btn">view rejected</a></div>
      <div class="box"><h3><?= $total_users; ?></h3><p>registered users</p><a href="accounts.php" class="btn">manage users</a></div>
      <div class="box"><h3><?= $total_comments; ?></h3><p>comments</p></div>
      <div class="box"><h3><?= $total_questions; ?></h3><p>questions</p></div>
   </div>

   <h1 class="heading">latest pending posts</h1>
   <div class="box-container">
      <?php
         $pending = $conn->prepare("SELECT * FROM blog WHERE status='pending' ORDER BY id DESC LIMIT 3");
         $pending->execute();
         if($pending->rowCount() > 0){
            while($row = $pending->fetch(PDO::FETCH_ASSOC)){
      ?>
      <div class="box">
         <h3 style="font-size:1.2rem;"><?= htmlspecialchars($row['title']); ?></h3>
         <p><b>Author:</b> <?= htmlspecialchars($row['name']); ?></p>
         <p><?= nl2br(htmlspecialchars(substr($row['content'],0,180))); ?>...</p>
         <a href="pending_posts.php" class="option-btn">review</a>
      </div>
      <?php }}else{ echo '<p class="empty">no pending posts</p>'; } ?>
   </div>
</section>

<script src="../js/admin_script.js"></script>
</body>
</html>
