ByteBlog MCA Clean Connected Version

Setup:
1. Copy byteblog_project folder to C:\xampp\htdocs\
2. Open phpMyAdmin.
3. Import schema.sql.
4. Start Apache and MySQL.
5. User site: http://localhost/byteblog_project/home.php
6. Admin login: http://localhost/byteblog_project/admin/admin_login.php

Default admin:
Username: admin
Password: 111

Important flow:
1. User registers/logs in.
2. User creates a post from Create Post.
3. Post status becomes pending.
4. Admin logs in and opens Pending Posts.
5. Admin approves the post.
6. Approved post appears on home.php and posts.php.

Connected modules:
- Admin dashboard is linked from public navbar when admin is logged in.
- Admin panel has View Site link.
- Users can see their post status in My Posts.
- Admin can approve, reject, edit, and delete all posts.
- User can edit own post. After edit, it goes back to pending approval.
