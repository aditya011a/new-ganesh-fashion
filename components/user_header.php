

<style>

.btn{
   display:block;
   text-align:center;
   background:#111;
   color:#fff;
   padding:10px;
   border-radius:6px;
   text-decoration:none;
   margin-bottom:10px;
   transition:0.3s;
}

.btn:hover{
   background:#e63946;
}

.flex-btn{
   display:flex;
   gap:10px;
}

.option-btn{
   flex:1;
   text-align:center;
   background:#eee;
   padding:8px;
   border-radius:6px;
   text-decoration:none;
   color:#333;
   transition:0.3s;
}

.option-btn:hover{
   background:#e63946;
   color:#fff;
}

.delete-btn{
   display:block;
   text-align:center;
   margin-top:10px;
   background:#e63946;
   color:#fff;
   padding:8px;
   border-radius:6px;
   text-decoration:none;
}

/* MESSAGE */

.message{
   background:#111;
   color:#fff;
   padding:12px;
   text-align:center;
   font-size:14px;
}

.message i{
   margin-left:10px;
   cursor:pointer;
}

</style>

<?php
   if(isset($message)){
      foreach($message as $msg){
         echo '
         <div class="message">
            <span>'.$msg.'</span>
            <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
         </div>
         ';
      }
   }
?>

<header class="header">
   

<section class="flex">

   <!-- LEFT NAV -->
   <nav class="navbar">
      <a href="home.php">Home</a>
      <a href="shop.php">Shop</a>
      <a href="about.php">About</a>
      <a href="orders.php">Orders</a>
      <a href="contact.php">Contact</a>
   </nav>

   <!-- CENTER LOGO -->
   <a href="home.php" class="logo">New Ganesh <span>Fashion</span></a>

   <!-- RIGHT ICONS -->

   <div class="icons">

      <?php
         $count_wishlist_items = $conn->prepare("SELECT * FROM `wishlist` WHERE user_id = ?");
         $count_wishlist_items->execute([$user_id]);
         $total_wishlist_counts = $count_wishlist_items->rowCount();

         $count_cart_items = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
         $count_cart_items->execute([$user_id]);
         $total_cart_counts = $count_cart_items->rowCount();
      ?>

      <div id="menu-btn" class="fas fa-bars"></div>

      <a href="search_page.php">
         <i class="fas fa-search"></i>
      </a>

      <a href="wishlist.php">
         <i class="fas fa-heart"></i>
         <span><?= $total_wishlist_counts; ?></span>
      </a>

      <a href="cart.php">
         <i class="fas fa-shopping-cart"></i>
         <span><?= $total_cart_counts; ?></span>
      </a>

      <div id="user-btn" class="fas fa-user"></div>

   </div>


   <!-- PROFILE BOX -->

   <div class="profile">

      <?php          
         $select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
         $select_profile->execute([$user_id]);

         if($select_profile->rowCount() > 0){
         $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
      ?>

      <p><?= $fetch_profile["name"]; ?></p>

      <a href="update_user.php" class="btn">Update Profile</a>

      <a href="components/user_logout.php" class="delete-btn" onclick="return confirm('logout from the website?');">
         Logout
      </a> 

      <?php }else{ ?>

      <p>Welcome to New Ganesh Fashion</p>

      <div class="flex-btn">
         <a href="user_register.php" class="option-btn">Register</a>
         <a href="user_login.php" class="option-btn">Login</a>
      </div>

      <?php } ?>

   </div>

</section>

</header>