<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
}

include 'components/wishlist_cart.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">

   <title>Shop</title>

   <!-- Font Awesome CDN -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- Custom CSS -->
   <link rel="stylesheet" href="css/style.css?v=3">

</head>

<body>

<?php include 'components/user_header.php'; ?>

<section class="products shop-products">

   <h1 class="heading">Latest Products.</h1>

   <div class="box-container">

   <?php

      $select_products = $conn->prepare("SELECT * FROM `products`");
      $select_products->execute();

      $products = $select_products->fetchAll(PDO::FETCH_ASSOC);

      if(count($products) > 0){

         foreach($products as $fetch_product){

   ?>

   <form action="" method="post" class="box cart-form" id="cartForm<?= $fetch_product['id']; ?>">

      <input type="hidden" name="pid" value="<?= $fetch_product['id']; ?>">
      <input type="hidden" name="name" value="<?= htmlspecialchars($fetch_product['name']); ?>">
      <input type="hidden" name="price" value="<?= $fetch_product['price']; ?>">
      <input type="hidden" name="image" value="<?= htmlspecialchars($fetch_product['image_01']); ?>">

      <!-- Wishlist -->
      <button
         class="fas fa-heart"
         type="submit"
         name="add_to_wishlist">
      </button>

      <!-- Product Image -->
      <a href="quick_view.php?pid=<?= $fetch_product['id']; ?>">
         <img
            src="uploaded_img/<?= htmlspecialchars($fetch_product['image_01']); ?>"
            alt="<?= htmlspecialchars($fetch_product['name']); ?>">
      </a>

      <div class="content">

         <!-- Product Name -->
         <div class="name">
            <?= htmlspecialchars($fetch_product['name']); ?>
         </div>

         <!-- Product Price -->
         <div class="price">
            <span>Rs.</span>
            <?= $fetch_product['price']; ?>
            <span>/-</span>
         </div>

         <!-- Size Options -->
         <div class="size-options">

            <input
               type="radio"
               name="size"
               value="S"
               id="s<?= $fetch_product['id']; ?>">

            <label for="s<?= $fetch_product['id']; ?>">S</label>


            <input
               type="radio"
               name="size"
               value="M"
               id="m<?= $fetch_product['id']; ?>">

            <label for="m<?= $fetch_product['id']; ?>">M</label>


            <input
               type="radio"
               name="size"
               value="L"
               id="l<?= $fetch_product['id']; ?>">

            <label for="l<?= $fetch_product['id']; ?>">L</label>


            <input
               type="radio"
               name="size"
               value="XL"
               id="xl<?= $fetch_product['id']; ?>">

            <label for="xl<?= $fetch_product['id']; ?>">XL</label>

         </div>

         <!-- Quantity -->
         <div class="flex">

            <input
               type="number"
               name="qty"
               class="qty"
               value="1"
               min="1"
               max="10">

         </div>

         <!-- Add To Cart -->
         <input
            type="submit"
            value="add to cart"
            class="btn"
            name="add_to_cart">

      </div>

   </form>

   <?php

         }

      }else{

         echo '<p class="empty">No products found!</p>';

      }

   ?>

   </div>

</section>

<?php include 'components/footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>