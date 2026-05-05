<?php
include 'components/connect.php';
session_start();
$user_id = $_SESSION['user_id'] ?? '';
if(!$user_id){
   header('location:login.php');
   exit;
}
include 'components/like_post.php';

if(isset($_POST['submit'])){
   $title = filter_var($_POST['title'], FILTER_SANITIZE_STRING);
   $content = filter_var($_POST['content'], FILTER_SANITIZE_STRING);
   $category = filter_var($_POST['category'], FILTER_SANITIZE_STRING);

   $u = $conn->prepare("SELECT name FROM users WHERE id = ?");
   $u->execute([$user_id]);
   $name = $u->fetchColumn();

   $image = '';
   if(!empty($_FILES['image']['name'])){
      $image = time().'_'.preg_replace('/[^A-Za-z0-9_.-]/','_',basename($_FILES['image']['name']));
      move_uploaded_file($_FILES['image']['tmp_name'], 'uploaded_img/'.$image);
   }

   $insert = $conn->prepare("INSERT INTO blog(admin_id,user_id,name,title,content,category,image,status) VALUES(NULL,?,?,?,?,?,?,?)");
   $insert->execute([$user_id,$name,$title,$content,$category,$image,'pending']);
   $message[] = 'post submitted for admin approval!';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Create Post</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'components/user_header.php'; ?>
<section class="form-container">
   <form method="POST" enctype="multipart/form-data">
      <h3>Create New Post</h3>
      <input type="text" name="title" required placeholder="Enter post title" class="box">
      <textarea name="content" required placeholder="Enter post content" class="box" cols="30" rows="10"></textarea>
      <select name="category" class="box" required>
         <option value="">Select category</option>
         <?php foreach(['nature','education','business','travel','news','gaming','sports','design','fashion','personal'] as $cat){ echo '<option value="'.$cat.'">'.ucfirst($cat).'</option>'; } ?>
      </select>
      <input type="file" name="image" accept="image/*" class="box">
      <input type="submit" name="submit" value="Submit for Approval" class="btn">
   </form>
</section>
<?php include 'components/footer.php'; ?>
<script src="js/script.js"></script>
</body>
</html>
