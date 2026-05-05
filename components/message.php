<?php
if(isset($message)){
   foreach($message as $msg){
      echo '<div class="toast"><span>'.htmlspecialchars($msg).'</span><i class="fas fa-times" onclick="this.parentElement.remove();"></i></div>';
   }
}
?>
