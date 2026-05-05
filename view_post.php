<?php include 'components/connect.php'; session_start(); $user_id=$_SESSION['user_id']??''; include 'components/like_post.php'; $post_id=$_GET['post_id']??0; ?>
<?php
if(isset($_POST['add_comment']) || isset($_POST['reply_comment'])){
   if($user_id==''){ $message[]='please login first!'; }
   else{
      $comment=filter_var($_POST['comment'],FILTER_SANITIZE_STRING);
      $parent_id=$_POST['parent_id'] ?? null;
      $u=$conn->prepare("SELECT name FROM users WHERE id=?"); $u->execute([$user_id]); $user_name=$u->fetchColumn();
      $a=$conn->prepare("SELECT admin_id FROM blog WHERE id=?"); $a->execute([$post_id]); $admin_id=$a->fetchColumn();
      $ins=$conn->prepare("INSERT INTO comments(post_id,admin_id,user_id,user_name,comment,parent_id) VALUES(?,?,?,?,?,?)");
      $ins->execute([$post_id,$admin_id,$user_id,$user_name,$comment,$parent_id]);
      $message[]='comment added!';
   }
}
if(isset($_POST['update_comment'])){
   $cid=$_POST['comment_id']; $comment=filter_var($_POST['comment'],FILTER_SANITIZE_STRING);
   $up=$conn->prepare("UPDATE comments SET comment=? WHERE id=? AND user_id=?"); $up->execute([$comment,$cid,$user_id]); $message[]='comment updated!';
}
if(isset($_GET['delete_comment']) && $user_id){
   $del=$conn->prepare("DELETE FROM comments WHERE id=? AND user_id=?"); $del->execute([$_GET['delete_comment'],$user_id]); $message[]='comment deleted!';
}
?>
<!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"><link rel="stylesheet" href="css/style.css"><title>View Post</title></head><body><?php include 'components/user_header.php'; ?>
<section class="posts-container"><h1 class="heading">post details</h1><div class="box-container single-post"><?php $select_posts=$conn->prepare("SELECT * FROM blog WHERE id=? AND status='active'"); $select_posts->execute([$post_id]); include 'components/post_loop.php'; ?></div></section>
<section class="comments"><h1 class="heading">add comment</h1><form method="post" class="comment-form"><textarea name="comment" class="box" maxlength="1000" required placeholder="write your comment"></textarea><input type="submit" name="add_comment" value="add comment" class="btn"></form><h1 class="heading">comments</h1><div class="box-container comment-list"><?php $c=$conn->prepare("SELECT * FROM comments WHERE post_id=? AND parent_id IS NULL ORDER BY id DESC"); $c->execute([$post_id]); if($c->rowCount()>0){ while($r=$c->fetch(PDO::FETCH_ASSOC)){ ?><div class="box comment-box"><div class="user"><i class="fas fa-user"></i><div><h3><?= htmlspecialchars($r['user_name']); ?></h3><span><?= htmlspecialchars($r['date']); ?></span></div></div><p><?= nl2br(htmlspecialchars($r['comment'])); ?></p><?php if($user_id && (int)$r['user_id']===(int)$user_id){ ?><form method="post" class="mini-form"><input type="hidden" name="comment_id" value="<?= $r['id']; ?>"><textarea name="comment" class="box"><?= htmlspecialchars($r['comment']); ?></textarea><button name="update_comment" class="option-btn">edit</button><a href="view_post.php?post_id=<?= $post_id; ?>&delete_comment=<?= $r['id']; ?>" onclick="return confirm('delete comment?')" class="delete-btn">delete</a></form><?php } ?><form method="post" class="reply-form"><input type="hidden" name="parent_id" value="<?= $r['id']; ?>"><input type="text" name="comment" class="box" placeholder="reply..." required><button name="reply_comment" class="inline-btn">reply</button></form><?php $rep=$conn->prepare("SELECT * FROM comments WHERE parent_id=? ORDER BY id ASC"); $rep->execute([$r['id']]); while($x=$rep->fetch(PDO::FETCH_ASSOC)){ ?><div class="reply-box"><b><?= htmlspecialchars($x['user_name']); ?></b><p><?= nl2br(htmlspecialchars($x['comment'])); ?></p></div><?php } ?></div><?php }} else echo '<p class="empty">no comments yet!</p>'; ?></div></section><?php include 'components/footer.php'; ?><script src='js/script.js'></script></body></html>
