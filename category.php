<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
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
   <title>Category</title>
   
   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php include 'components/user_header.php'; ?>

<section class="products">

   <h1 class="heading">Category</h1>

   <div class="box-container">

   <?php
     $category = $_GET['category'];
     $select_products = $conn->prepare("SELECT * FROM `products` WHERE name LIKE '%{$category}%'"); 
     $select_products->execute();
     if($select_products->rowCount() > 0){
      while($fetch_product = $select_products->fetch(PDO::FETCH_ASSOC)){
   ?>
   <form action="" method="post" class="box cart-form" id="cartForm<?= $fetch_product['id']; ?>">

   <input type="hidden" name="pid" value="<?= $fetch_product['id']; ?>">
   <input type="hidden" name="name" value="<?= $fetch_product['name']; ?>">
   <input type="hidden" name="price" value="<?= $fetch_product['price']; ?>">
   <input type="hidden" name="image" value="<?= $fetch_product['image_01']; ?>">

   <!-- icons -->
  <button class="fas fa-heart" type="submit" name="add_to_wishlist"></button>

   <!-- image -->
    <a href="quick_view.php?pid=<?= $fetch_product['id'];?>">
   <img src="uploaded_img/<?= $fetch_product['image_01']; ?>" alt="">
    </a>
<div class="content">

   <div class="name"><?= $fetch_product['name']; ?></div>

   <div class="price">
      <span>Rs.</span><?= $fetch_product['price']; ?><span>/-</span>
   </div>
<!-- sizw option -->
 
   <div class="size-options">
      <input type="radio" name="size" value="S" id="s<?= $fetch_product['id']; ?>">
      <label for="s<?= $fetch_product['id']; ?>">S</label>

      <input type="radio" name="size" value="M" id="m<?= $fetch_product['id']; ?>">
      <label for="m<?= $fetch_product['id']; ?>">M</label>

      <input type="radio" name="size" value="L" id="l<?= $fetch_product['id']; ?>">
      <label for="l<?= $fetch_product['id']; ?>">L</label>

      <input type="radio" name="size" value="XL" id="xl<?= $fetch_product['id']; ?>">
      <label for="xl<?= $fetch_product['id']; ?>">XL</label>
   </div>

   <div class="flex">
      <input type="number" name="qty" class="qty" value="1">
   </div>

   <input type="submit" value="add to cart" class="btn" name="add_to_cart">

</div>

</form>
   <?php
      }
   }else{
      echo '<p class="empty">no products found!</p>';
   }
   ?>

   </div>

</section>













<?php include 'components/footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>