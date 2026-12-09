<?php

include 'components/connect.php';

session_start();

if (isset($_SESSION['user_id'])) {
   $user_id = $_SESSION['user_id'];
} else {
   $user_id = '';
};

include 'components/wishlist_cart.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Quick view</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>

<body>

   <?php include 'components/user_header.php'; ?>

   <section class="quick-view">

      <h1 class="heading">Quick view</h1>

      <?php
      $pid = $_GET['pid'];
      $select_products = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
      $select_products->execute([$pid]);
      $fetch_product = $select_products->fetch(PDO::FETCH_ASSOC);

      if ($fetch_product) {
         $category = $fetch_product['category'];

         $select_similar = $conn->prepare("
   SELECT * FROM products
   WHERE category = ? AND id != ?
   LIMIT 4
   ");

         $select_similar->execute([$category, $pid]);
      }
      ?>
      <form action="" method="post" class="quick-card">

         <input type="hidden" name="pid" value="<?= $fetch_product['id']; ?>">
         <input type="hidden" name="name" value="<?= $fetch_product['name']; ?>">
         <input type="hidden" name="price" value="<?= $fetch_product['price']; ?>">
         <input type="hidden" name="image" value="<?= $fetch_product['image_01']; ?>">

         <div class="quick-grid">

            <!-- LEFT: IMAGE -->
            <div class="quick-images">

               <div class="main-img">
                  <span class="arrow left">&#10094;</span>

                  <img id="mainImage" src="uploaded_img/<?= $fetch_product['image_01']; ?>">
                  <span class="arrow right">&#10095;</span>

               </div>

               <div class="thumbs">
                  <img src="uploaded_img/<?= $fetch_product['image_01']; ?>" class="thumb active">
                  <img src="uploaded_img/<?= $fetch_product['image_02']; ?>" class="thumb">
                  <img src="uploaded_img/<?= $fetch_product['image_03']; ?>" class="thumb">
               </div>

            </div>

            <!-- RIGHT: DETAILS -->
            <div class="quick-details">

               <h2><?= $fetch_product['name']; ?></h2>

               <div class="price">Rs. <?= $fetch_product['price']; ?>/-</div>

               <p class="desc"><?= $fetch_product['details']; ?></p>

               <!-- SIZE -->
                <div class="size-options">

                     <input type="radio" name="size" value="S" id="s<?= $fetch_product['id']; ?>">
                     <label for="s<?= $fetch_product['id']; ?>">S</label>

                     <input type="radio" name="size" value="M" id="m<?= $fetch_product['id']; ?>" >
                     <label for="m<?= $fetch_product['id']; ?>">M</label>

                     <input type="radio" name="size" value="L" id="l<?= $fetch_product['id']; ?>" >
                     <label for="l<?= $fetch_product['id']; ?>">L</label>

                     <input type="radio" name="size" value="XL" id="xl<?= $fetch_product['id']; ?>">
                     <label for="xl<?= $fetch_product['id']; ?>">XL</label>

                  </div>

               <!-- QTY -->
               <input type="number" name="qty" value="1" min="1" max="10" class="qty-box">

               <!-- BUTTONS -->
               <div class="btn-group">
                  <input type="submit" name="add_to_cart" value="Add To Cart" class="btn primary">
                  <input type="submit" name="add_to_wishlist" value="Wishlist" class="btn secondary">
               </div>

            </div>

         </div>

      </form>
      <?php

      ?>

   </section>

   <section class="similar-product">

      <h2 class="heading">Similar Products</h2>

      <div class="box-container">

         <?php
         if ($select_similar->rowCount() > 0) {
            while ($fetch_similar = $select_similar->fetch(PDO::FETCH_ASSOC)) {
         ?>

               <form action="" method="post" class="box cart-form">

                  <input type="hidden" name="pid" value="<?= $fetch_similar['id']; ?>">
                  <input type="hidden" name="name" value="<?= $fetch_similar['name']; ?>">
                  <input type="hidden" name="price" value="<?= $fetch_similar['price']; ?>">
                  <input type="hidden" name="image" value="<?= $fetch_similar['image_01']; ?>">

                  <!-- wishlist -->
                  <button class="fas fa-heart" type="submit" name="add_to_wishlist"></button>

                  <!-- image -->
                  <a href="quick_view.php?pid=<?= $fetch_similar['id']; ?>">
                     <img src="uploaded_img/<?= $fetch_similar['image_01']; ?>" alt="">
                  </a>

                  <div class="content">

                     <div class="name"><?= $fetch_similar['name']; ?></div>

                     <div class="price">
                        <span>Rs.</span><?= $fetch_similar['price']; ?><span>/-</span>
                     </div>

                     


                  </div>

               </form>

         <?php
            }
         } else {
            echo '<p class="empty">No similar products found!</p>';
         }
         ?>

      </div>


   </section>








   <?php include 'components/footer.php'; ?>

   <script src="js/script.js"></script>
   <script>

setInterval(() => {
   let msgs = document.querySelectorAll('.message');

   msgs.forEach(msg => {
      if (!msg.classList.contains('processed')) {

         msg.classList.add('processed');

         setTimeout(() => {
            msg.style.transition = "opacity 0.5s";
            msg.style.opacity = "0";

            setTimeout(() => {
               msg.remove();
            }, 500);

         }, 3000);
      }
   });

}, 500);
      
      
      
   </script>

</body>

</html>