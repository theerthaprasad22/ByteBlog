<header class="header">
   <section class="flex">
      <a href="home.php" class="logo">ByteBlog</a>

      <nav class="navbar">
         <a href="home.php"><i class="fas fa-home"></i> home</a>
         <a href="posts.php"><i class="fas fa-newspaper"></i> posts</a>
         <a href="questions.php"><i class="fas fa-question-circle"></i> Q&amp;A</a>
         <a href="create_post.php"><i class="fas fa-pen"></i> create post</a>
         <?php if(isset($_SESSION['user_id']) && $_SESSION['user_id'] != ''){ ?>
            <a href="my_posts.php"><i class="fas fa-folder-open"></i> my posts</a>
         <?php } ?>
         <?php if(isset($_SESSION['admin_id']) && $_SESSION['admin_id'] != ''){ ?>
            <a href="admin/dashboard.php"><i class="fas fa-user-shield"></i> admin panel</a>
         <?php }else{ ?>
            <a href="admin/admin_login.php"><i class="fas fa-lock"></i> admin login</a>
         <?php } ?>
      </nav>

      <form action="search.php" method="get" class="search-form">
         <input type="text" name="q" placeholder="Search blogs" maxlength="100" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
         <select name="category">
            <option value="">All</option>
            <?php
               foreach(['nature','education','business','travel','news','gaming','sports','design','fashion','personal'] as $cat){
                  $sel = (($_GET['category'] ?? '') == $cat) ? 'selected' : '';
                  echo "<option value=\"$cat\" $sel>".ucfirst($cat)."</option>";
               }
            ?>
         </select>
         <button type="submit" class="fas fa-search" title="Search"></button>
      </form>

      <div class="icons">
         <button type="button" id="dark-toggle" title="Dark mode"><i class="fas fa-moon"></i></button>
         <div id="menu-btn" class="fas fa-bars" title="Menu"></div>
         <div id="user-btn" class="fas fa-user" title="User"></div>
      </div>

      <div class="profile">
         <?php
            $header_user_id = $_SESSION['user_id'] ?? '';
            if($header_user_id){
               $select_profile = $conn->prepare("SELECT * FROM users WHERE id = ?");
               $select_profile->execute([$header_user_id]);
               $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
               if($fetch_profile){
         ?>
         <p><?= htmlspecialchars($fetch_profile['name']); ?></p>
         <a href="profile.php?user_id=<?= $header_user_id; ?>" class="btn">profile</a>
         <a href="my_posts.php" class="btn">my posts</a>
         <a href="update.php" class="option-btn">update</a>
         <a href="logout.php" onclick="return confirm('logout?');" class="delete-btn">logout</a>
         <?php }}else{ ?>
         <p>please login first!</p>
         <div class="flex-btn">
            <a href="login.php" class="option-btn">login</a>
            <a href="register.php" class="btn">register</a>
         </div>
         <?php } ?>

         <?php if(isset($_SESSION['admin_id']) && $_SESSION['admin_id'] != ''){ ?>
            <a href="admin/dashboard.php" class="btn">admin panel</a>
         <?php } ?>
      </div>
   </section>
</header>
<?php include 'components/message.php'; ?>
