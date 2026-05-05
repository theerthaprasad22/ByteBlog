<?php
include '../components/connect.php';
session_start();
$admin_id = $_SESSION['admin_id'] ?? '';
if(!$admin_id){
   header('location:admin_login.php');
   exit;
}
$status = $_GET['status'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>All Posts</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="../css/admin_style.css">
</head>
<body>
<?php include '../components/admin_header.php'; ?>

<section class="show-posts">
   <h1 class="heading">all posts</h1>
   <div class="more-btn">
      <a href="view_posts.php" class="btn">all</a>
      <a href="view_posts.php?status=active" class="btn">active</a>
      <a href="view_posts.php?status=pending" class="option-btn">pending</a>
      <a href="view_posts.php?status=rejected" class="delete-btn">rejected</a>
   </div>

   <div class="box-container">
      <?php
         if($status){
            $posts = $conn->prepare("SELECT * FROM blog WHERE status=? ORDER BY id DESC");
            $posts->execute([$status]);
         }else{
            $posts = $conn->prepare("SELECT * FROM blog ORDER BY id DESC");
            $posts->execute();
         }
         if($posts->rowCount() > 0){
            while($post = $posts->fetch(PDO::FETCH_ASSOC)){
      ?>
      <div class="box">
         <?php if(!empty($post['image'])){ ?>
            <img src="../uploaded_img/<?= htmlspecialchars($post['image']); ?>" class="post-image" alt="">
         <?php } ?>
         <p><b>Status:</b> <span><?= htmlspecialchars($post['status']); ?></span></p>
         <p><b>Author:</b> <?= htmlspecialchars($post['name']); ?></p>
         <h3 style="font-size:1.2rem;"><?= htmlspecialchars($post['title']); ?></h3>
         <p><?= nl2br(htmlspecialchars(substr($post['content'],0,180))); ?>...</p>
         <div class="flex-btn">
            <a class="option-btn" href="edit_post.php?id=<?= $post['id']; ?>">edit</a>
            <a onclick="return confirm('delete this post?')" class="delete-btn" href="delete_post.php?id=<?= $post['id']; ?>">delete</a>
         </div>
      </div>
      <?php }}else{ echo '<p class="empty">no posts found</p>'; } ?>
   </div>
</section>

<script src="../js/admin_script.js"></script>
</body>
</html>
