<?php
if(isset($_POST['like_post'])){
   if($user_id == ''){
      $message[] = 'please login first!';
   }else{
      $post_id = $_POST['post_id'];
      $check = $conn->prepare("SELECT * FROM likes WHERE user_id=? AND post_id=?");
      $check->execute([$user_id,$post_id]);
      if($check->rowCount()>0){
         $del = $conn->prepare("DELETE FROM likes WHERE user_id=? AND post_id=?");
         $del->execute([$user_id,$post_id]);
         $message[]='post unliked';
      }else{
         $ins = $conn->prepare("INSERT INTO likes(user_id,post_id) VALUES(?,?)");
         $ins->execute([$user_id,$post_id]);
         $message[]='post liked';
      }
   }
}
?>
