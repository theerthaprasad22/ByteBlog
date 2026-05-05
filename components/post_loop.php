<?php
if($select_posts->rowCount() > 0){
   while($fetch_posts = $select_posts->fetch(PDO::FETCH_ASSOC)){
      $post_id = $fetch_posts['id'];
      $count_post_comments = $conn->prepare("SELECT * FROM comments WHERE post_id = ?");
      $count_post_comments->execute([$post_id]);
      $total_post_comments = $count_post_comments->rowCount();
      $count_post_likes = $conn->prepare("SELECT * FROM likes WHERE post_id = ?");
      $count_post_likes->execute([$post_id]);
      $total_post_likes = $count_post_likes->rowCount();
      $confirm_likes = $conn->prepare("SELECT * FROM likes WHERE user_id = ? AND post_id = ?");
      $confirm_likes->execute([$user_id, $post_id]);
?>
<form class="box post-card" method="post">
   <input type="hidden" name="post_id" value="<?= $post_id; ?>">
   <input type="hidden" name="admin_id" value="<?= htmlspecialchars($fetch_posts['admin_id'] ?? ''); ?>">
   <div class="post-admin">
      <i class="fas fa-user"></i>
      <div>
         <a href="profile.php?user_id=<?= (int)($fetch_posts['user_id'] ?? 0); ?>"><?= htmlspecialchars($fetch_posts['name']); ?></a>
         <div><?= htmlspecialchars($fetch_posts['date']); ?></div>
      </div>
   </div>
   <?php if(!empty($fetch_posts['image'])){ ?>
      <img src="uploaded_img/<?= htmlspecialchars($fetch_posts['image']); ?>" class="post-image" alt="">
   <?php } ?>
   <div class="post-title"><?= htmlspecialchars($fetch_posts['title']); ?></div>
   <div class="post-content content-150"><?= nl2br(htmlspecialchars($fetch_posts['content'])); ?></div>
   <a href="view_post.php?post_id=<?= $post_id; ?>" class="inline-btn">read more</a>
   <?php if($user_id && (int)($fetch_posts['user_id'] ?? 0) === (int)$user_id){ ?>
      <a href="edit_my_post.php?id=<?= $post_id; ?>" class="option-btn small-btn">edit my post</a>
   <?php } ?>
   <?php if(isset($_SESSION['admin_id']) && $_SESSION['admin_id'] != ''){ ?>
      <a href="admin/edit_post.php?id=<?= $post_id; ?>" class="option-btn small-btn">admin edit</a>
      <a href="admin/delete_post.php?id=<?= $post_id; ?>" onclick="return confirm('delete this post?');" class="delete-btn small-btn">admin delete</a>
   <?php } ?>
   <a href="category.php?category=<?= urlencode($fetch_posts['category']); ?>" class="post-cat"><i class="fas fa-tag"></i> <span><?= htmlspecialchars($fetch_posts['category']); ?></span></a>
   <div class="icons">
      <a href="view_post.php?post_id=<?= $post_id; ?>"><i class="fas fa-comment"></i><span>(<?= $total_post_comments; ?>)</span></a>
      <button type="submit" name="like_post"><i class="fas fa-heart" style="<?php if($confirm_likes->rowCount() > 0){ echo 'color:var(--red);'; } ?>"></i><span>(<?= $total_post_likes; ?>)</span></button>
   </div>
</form>
<?php }} else { echo '<p class="empty">no posts found!</p>'; } ?>
