<?php
include '../components/connect.php';
session_start();
$admin_id = $_SESSION['admin_id'] ?? '';
if(!$admin_id){
   header('location:admin_login.php');
   exit;
}

if(isset($_POST['approve_post'])){
   $post_id = $_POST['post_id'];
   $update = $conn->prepare("UPDATE blog SET status='active', admin_id=?, rejection_reason='' WHERE id=?");
   $update->execute([$admin_id, $post_id]);
   $message[] = 'post approved and published!';
}

if(isset($_POST['reject_post'])){
   $post_id = $_POST['post_id'];
   $reason = filter_var($_POST['reason'] ?? 'Rejected by admin', FILTER_SANITIZE_STRING);
   $update = $conn->prepare("UPDATE blog SET status='rejected', admin_id=?, rejection_reason=? WHERE id=?");
   $update->execute([$admin_id, $reason, $post_id]);
   $message[] = 'post rejected!';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Pending Posts</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="../css/admin_style.css">
</head>
<body>
<?php include '../components/admin_header.php'; include '../components/message.php'; ?>

<section class="posts-container">
   <h1 class="heading">pending post approvals</h1>

   <div class="box-container">
      <?php
         $posts = $conn->prepare("SELECT * FROM blog WHERE status='pending' ORDER BY id DESC");
         $posts->execute();
         if($posts->rowCount() > 0){
            while($post = $posts->fetch(PDO::FETCH_ASSOC)){
      ?>
      <div class="box">
         <h3 style="font-size:1.3rem;"><?= htmlspecialchars($post['title']); ?></h3>
         <p><b>Author:</b> <?= htmlspecialchars($post['name']); ?></p>
         <p><b>Category:</b> <?= htmlspecialchars($post['category']); ?></p>
         <p><?= nl2br(htmlspecialchars($post['content'])); ?></p>

         <?php if(!empty($post['image'])){ ?>
            <img src="../uploaded_img/<?= htmlspecialchars($post['image']); ?>" class="post-image" alt="">
         <?php } ?>

         <form method="post">
            <input type="hidden" name="post_id" value="<?= $post['id']; ?>">
            <input type="text" name="reason" class="box" placeholder="rejection reason optional">
            <div class="flex-btn">
               <button type="submit" name="approve_post" class="btn">approve</button>
               <button type="submit" name="reject_post" class="delete-btn" onclick="return confirm('reject this post?');">reject</button>
            </div>
         </form>
      </div>
      <?php }}else{ echo '<p class="empty">no pending posts</p>'; } ?>
   </div>
</section>

<script src="../js/admin_script.js"></script>
</body>
</html>
