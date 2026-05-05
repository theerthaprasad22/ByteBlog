<?php
include 'components/connect.php';
session_start();
$user_id = $_SESSION['user_id'] ?? '';
if(!$user_id){
   header('location:login.php');
   exit;
}
include 'components/like_post.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>My Posts</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'components/user_header.php'; ?>

<section class="posts-container">
   <h1 class="heading">my posts</h1>
   <div class="box-container">
      <?php
         $posts = $conn->prepare("SELECT * FROM blog WHERE user_id=? ORDER BY id DESC");
         $posts->execute([$user_id]);
         if($posts->rowCount() > 0){
            while($post = $posts->fetch(PDO::FETCH_ASSOC)){
      ?>
      <div class="box post-card">
         <p><b>Status:</b> <span><?= htmlspecialchars($post['status']); ?></span></p>
         <?php if($post['status'] == 'rejected' && !empty($post['rejection_reason'])){ ?>
            <p><b>Reason:</b> <?= htmlspecialchars($post['rejection_reason']); ?></p>
         <?php } ?>
         <?php if(!empty($post['image'])){ ?>
            <img src="uploaded_img/<?= htmlspecialchars($post['image']); ?>" class="post-image" alt="">
         <?php } ?>
         <div class="post-title"><?= htmlspecialchars($post['title']); ?></div>
         <div class="post-content content-150"><?= nl2br(htmlspecialchars($post['content'])); ?></div>
         <a href="edit_my_post.php?id=<?= $post['id']; ?>" class="option-btn">edit</a>
         <?php if($post['status'] == 'active'){ ?>
            <a href="view_post.php?post_id=<?= $post['id']; ?>" class="btn">view</a>
         <?php } ?>
      </div>
      <?php }}else{ echo '<p class="empty">you have not created any posts yet!</p>'; } ?>
   </div>
</section>

<?php include 'components/footer.php'; ?>
<script src="js/script.js"></script>
</body>
</html>
