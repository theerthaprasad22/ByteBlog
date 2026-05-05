<?php
include '../components/connect.php';
session_start();
$admin_id = $_SESSION['admin_id'] ?? '';
if(!$admin_id){
   header('location:admin_login.php');
   exit;
}

$id = $_GET['id'] ?? 0;

if(isset($_POST['save'])){
   $title = filter_var($_POST['title'], FILTER_SANITIZE_STRING);
   $content = filter_var($_POST['content'], FILTER_SANITIZE_STRING);
   $category = filter_var($_POST['category'], FILTER_SANITIZE_STRING);
   $status = filter_var($_POST['status'], FILTER_SANITIZE_STRING);
   $reason = filter_var($_POST['rejection_reason'] ?? '', FILTER_SANITIZE_STRING);

   $update = $conn->prepare("UPDATE blog SET title=?, content=?, category=?, status=?, admin_id=?, rejection_reason=? WHERE id=?");
   $update->execute([$title, $content, $category, $status, $admin_id, $reason, $id]);
   $message[] = 'post updated successfully!';
}

$select = $conn->prepare("SELECT * FROM blog WHERE id=?");
$select->execute([$id]);
$post = $select->fetch(PDO::FETCH_ASSOC);
if(!$post){
   die('Post not found');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Edit Post</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="../css/admin_style.css">
</head>
<body>
<?php include '../components/admin_header.php'; include '../components/message.php'; ?>

<section class="post-editor">
   <h1 class="heading">edit post</h1>
   <form method="post">
      <input class="box" name="title" required value="<?= htmlspecialchars($post['title']); ?>">
      <textarea class="box" name="content" required><?= htmlspecialchars($post['content']); ?></textarea>
      <select class="box" name="category">
         <?php foreach(['nature','education','business','travel','news','gaming','sports','design','fashion','personal'] as $cat){ ?>
            <option value="<?= $cat; ?>" <?= $post['category']==$cat?'selected':''; ?>><?= ucfirst($cat); ?></option>
         <?php } ?>
      </select>
      <select class="box" name="status">
         <?php foreach(['active','pending','rejected','deactive'] as $status){ ?>
            <option value="<?= $status; ?>" <?= $post['status']==$status?'selected':''; ?>><?= ucfirst($status); ?></option>
         <?php } ?>
      </select>
      <input class="box" name="rejection_reason" placeholder="rejection reason if rejected" value="<?= htmlspecialchars($post['rejection_reason'] ?? ''); ?>">
      <input type="submit" name="save" value="save changes" class="btn">
   </form>
</section>

<script src="../js/admin_script.js"></script>
</body>
</html>
