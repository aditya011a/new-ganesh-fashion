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
   <title>New Ganesh</title>

   <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css" />

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <link rel="stylesheet" href="css/style.css?v=2">

   <style>
      /* GLOBAL FULL WIDTH FIX */

      * {
         box-sizing: border-box;
      }

      body {
         margin: 0;
         padding: 0;
      }

      /* IMPORTANT OVERRIDE */

      .home,
      .top-features,
      .category,
      .new-arrivals,
      .home-products {
         width: 100%;
         max-width: 100%;
         margin: 0;
      }

      /* HOME SLIDER FULL WIDTH IMAGE */

      .home {
         width: 100%;
         padding: 0;
      }

      .home .swiper {
         width: 100%;
      }

      .home .slide {
         position: relative;
         width: 100%;
         height: 80vh;
         padding: 0;
         display: block;
         overflow: hidden;
         border-radius: 0;
         box-shadow: none;
      }

      /* IMAGE FULL WIDTH */
      .home .slide .image a {
         display: block;
         width: 100%;
         height: 100%;
         cursor: pointer;
      }

      .home .slide .image a img {
         width: 100%;
         height: 100%;
         object-fit: cover;
         display: block;
      }

      .home .slide .image {
         width: 100%;
         height: 100%;
      }

      .home .slide .image img {
         width: 100%;
         height: 100%;
         object-fit: cover;
         display: block;
      }

      /* slide img hover */
      .home .slide .image img {
         transition: 0.4s;
      }

      .home .slide .image:hover img {
         transform: scale(1.05);
      }

      /* slide img hover close */


      /* CONTENT ON TOP OF IMAGE */

      .home .slide .content {
         position: absolute;
         top: 50%;
         left: 8%;
         transform: translateY(-50%);
         color: #fff;
         max-width: 500px;
      }

      /* TEXT STYLE */

      .home .slide .content span {
         font-size: 1.6rem;
         letter-spacing: 2px;
      }

      .home .slide .content h3 {
         font-size: 4rem;
         margin: 10px 0;
      }

      .home .slide .content p {
         font-size: 1.3rem;
         margin-bottom: 20px;
      }

      /* DARK OVERLAY FOR READABILITY */

      .home .slide::before {
         content: "";
         position: absolute;
         top: 0;
         left: 0;
         width: 100%;
         height: 100%;
         background: rgba(0, 0, 0, 0.35);
         pointer-events: none;
      }

      /* BUTTONS */

      .btn {
         width: 100%;
         display: inline-block;
         padding: 10px;
         background: #111;
         color: #fff;
         font-size: 1.4rem;
         text-transform: uppercase;
         transition: .3s;
      }

      .btn:hover {
         background: #c5a059;
      }

      /* TOP FEATURE BAR */

      .top-features {
         width: 100%;
         background: #d9e5e7;
         display: flex;
         justify-content: space-around;
         align-items: center;
         padding: 30px 5%;
         flex-wrap: wrap;
         gap: 20px;
         margin-top: 60px;
      }

      .feature-box {
         display: flex;
         align-items: center;
         gap: 12px;
         font-size: 16px;
         color: #111;
      }

      .feature-box i {
         font-size: 28px;
         color: #000;
      }

      .feature-box p {
         margin: 0;
         line-height: 1.3;
      }

      /* SIZE OPTIONS */

      .size-options {
         display: flex;
         justify-content: center;
         flex-wrap: wrap;
         gap: 8px;
         margin-top: 10px;
      }

      .size-options input {
         display: none;
      }

      .size-options label {
         border: 1px solid #ccc;
         padding: 5px 10px;
         font-size: 13px;
         cursor: pointer;
         transition: 0.3s;
      }

      .size-options input:checked+label {
         background: #111;
         color: #fff;
         border-color: #111;
      }

      .size-options label:hover {
         background: #111;
         color: #fff;
      }

      /* CATEGORY STYLE (SouledStore style) */

      .category {
         width: 100%;
         padding: 80px 6%;
         background: #fff;
      }

      .category .heading {
         text-align: center;
         font-size: 32px;
         margin-bottom: 50px;
         font-weight: 700;
      }

      /* NEW ARRIVALS SECTION */

      .new-arrivals {
         width: 100%;
         padding: 80px 6%;
         background: #fff;
      }

      .new-arrivals .heading {
         text-align: center;
         font-size: 32px;
         margin-bottom: 50px;
         font-weight: 700;
      }

      /* GRID */

      .arrival-container {
         display: grid;
         grid-template-columns: repeat(4, 1fr);
         gap: 30px;
      }

      /* CARD */

      .arrival-card {
         position: relative;
         overflow: hidden;
         border-radius: 8px;
         background: #fff;
         transition: 0.3s;
         min-width: 0;
      }

      /* IMAGE */

      .arrival-card .image-box {
         position: relative;
         height: 320px;
         overflow: hidden;
      }

      .arrival-card .new-badge {
         position: absolute;
         top: 10px;
         left: 10px;
         background: linear-gradient(45deg, #ff416c, #ff4b2b);
         color: white;
         padding: 6px 12px;
         font-size: 11px;
         font-weight: bold;
         border-radius: 20px;
         letter-spacing: 1px;
         box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
         z-index: 10;
      }


      .arrival-card img {
         width: 100%;
         height: 100%;
         object-fit: cover;
         display: block;
         transition: 0.4s;
      }

      /* HOVER ZOOM */

      .arrival-card:hover img {
         transform: scale(1.08);
      }

      /* HOVER ACTIONS */

      .product-actions {
         position: absolute;
         bottom: -60px;
         left: 0;
         width: 100%;
         display: flex;
         justify-content: center;
         gap: 10px;
         transition: 0.3s;
      }

      .arrival-card:hover .product-actions {
         bottom: 15px;
      }

      /* BUTTON */

      .action-btn {
         margin-bottom: 6% !important;
         background: rgba(0, 0, 0, 0.6);
         color: #fff;
         padding: 8px 14px;
         border-radius: 8px;
         font-size: 13px;
         border: none;
         cursor: pointer;
         transition: 0.3s ease;
         backdrop-filter: blur(6px);
         display: inline-block;
         margin: 5px;
      }

      /* Hover */
      .action-btn:hover {
         background: linear-gradient(135deg, #00bcd4, #2196f3);
         transform: translateY(-2px);
      }

      .box {
         position: relative;
      }

      .box .action-btn {
         position: relative;
         top: -40px;
         /* adjust manually */
      }


      /* INFO */

      .info {
         padding: 15px;
         text-align: center;
      }

      .info h3 {
         font-size: 16px;
         margin-bottom: 5px;
      }

      .price {
         font-size: 16px;
         font-weight: 600;
         color: #c5a059;
      }

      /* GRID */

      .category-grid {
         display: grid;
         grid-template-columns: repeat(3, 1fr);
         gap: 25px;
      }

      /* CARD */

      .category-card {
         position: relative;
         overflow: hidden;
         border-radius: 8px;
         cursor: pointer;
         min-width: 0;
      }

      /* IMAGE */

      .category-card img {
         width: 100%;
         height: 420px;
         object-fit: cover;
         display: block;
         transition: 0.4s ease;
      }

      /* HOVER ZOOM */

      .category-card:hover img {
         transform: scale(1.1);
      }

      /* DARK GRADIENT */

      .category-card::after {
         content: "";
         position: absolute;
         bottom: 0;
         left: 0;
         width: 100%;
         height: 150px;
         background: linear-gradient(to top, rgba(0, 0, 0, 0.8), transparent);
      }

      /* TEXT */

      .category-name {
         position: absolute;
         bottom: 20px;
         left: 20px;
         color: #fff;
         font-size: 24px;
         font-weight: 600;
         z-index: 2;
      }

      /* PRODUCTS */

      .home-products {
         width: 100%;
         padding: 80px 8%;
      }

      .products-slider {
         width: 100%;
      }

      /* SWIPER BULLETS */

      .swiper-pagination-bullet {
         width: 12px;
         height: 12px;
         background: #111;
      }

      .swiper-pagination-bullet-active {
         width: 35px;
         border-radius: 20px;
         background: #c5a059;
      }

      /* ============================= */
      /* TABLET VIEW */
      /* ============================= */

      @media (max-width:1024px) {

         .home .slide,
         .home .slide .image,
         .home .slide .image a {
            height: auto;
         }

         .home .slide .image img,
         .home .slide .image a img {
            height: auto;
            object-fit: contain;
         }

         .home .slide .content {
            left: 5%;
            max-width: 420px;
         }

         .home .slide .content h3 {
            font-size: 3rem;
         }

         .home .slide .content p {
            font-size: 1.2rem;
         }

         .category {
            padding: 50px 5%;
         }

         .category-grid {
            grid-template-columns: repeat(2, 1fr);
         }

         .new-arrivals {
            padding: 50px 5%;
         }

         .arrival-container {
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
         }

         .arrival-card .image-box {
            height: 280px;
         }

         .home-products {
            padding: 50px 5%;
         }

      }

      /* ============================= */
      /* MOBILE VIEW */
      /* ============================= */

      @media (max-width:768px) {

         .home .slide .content {
            left: 5%;
            right: 5%;
            max-width: 100%;
         }

         .home .slide .content span {
            font-size: 1.2rem;
         }

         .home .slide .content h3 {
            font-size: 2.2rem;
         }

         .home .slide .content p {
            font-size: 1rem;
         }

         .btn {
            font-size: 1.1rem;
            padding: .8rem 1.8rem;
         }

         /* FEATURE BAR */

         .top-features {
            flex-direction: column;
            align-items: center;
            gap: 16px;
            padding: 24px 16px;
            margin-top: 24px;
         }

         .feature-box {
            width: 100%;
            max-width: 280px;
            justify-content: flex-start;
            text-align: left;
            gap: 14px;
         }

         .feature-box i {
            width: 32px;
            text-align: center;
            flex-shrink: 0;
            font-size: 24px;
         }

         .feature-box p {
            font-size: 14px;
            line-height: 1.4;
         }

         .feature-box p strong {
            font-size: 15px;
         }

         /* CATEGORY */

         .category {
            padding: 40px 16px;
         }

         .category .heading {
            font-size: 26px;
            margin-bottom: 24px;
         }

         .category-card img {
            height: 280px;
         }

         /* ARRIVALS */

         .new-arrivals {
            padding: 40px 16px;
         }

         .new-arrivals .heading {
            font-size: 26px;
            margin-bottom: 24px;
         }

         .arrival-container {
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
         }

         .arrival-card .image-box {
            height: 230px;
         }

         .product-actions {
            bottom: 10px;
         }

         /* PRODUCTS */

         .home-products .heading {
            font-size: 26px;
            margin-bottom: 24px;
         }

         .home-products .slide img {
            height: 18rem;
            object-fit: contain;
         }

      }

      @media (max-width:600px) {

         .category-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
         }

         .category-card img {
            height: 185px;
         }

         .category-name {
            font-size: 16px;
            bottom: 12px;
            left: 12px;
            right: 12px;
         }

      }

      /* ============================= */
      /* SMALL MOBILE */
      /* ============================= */

      @media (max-width:480px) {

         .home .swiper-pagination-bullet {
            width: 8px;
            height: 8px;
         }

         .home .swiper-pagination-bullet-active {
            width: 22px;
         }

         .home .slide .content h3 {
            font-size: 1.8rem;
         }

         .home .slide .content p {
            display: none;
         }

         .btn {
            font-size: 1rem;
            padding: .7rem 1.4rem;
         }

         .top-features {
            margin-top: 16px;
            padding: 20px 16px;
            gap: 14px;
         }

         /* FEATURE ICON */

         .feature-box i {
            font-size: 22px;
         }

         .feature-box p {
            font-size: 13.5px;
         }

         /* CATEGORY */

         .category-card img {
            height: 165px;
         }

         .category-name {
            font-size: 14px;
            bottom: 10px;
            left: 10px;
            right: 10px;
         }

         /* ARRIVALS */

         .arrival-container {
            grid-template-columns: 1fr;
            gap: 18px;
         }

         .arrival-card .image-box {
            height: 260px;
         }

      }
   </style>

</head>

<body>

   <?php include 'components/user_header.php'; ?>
   <?php
   if (isset($_SESSION['success'])) {
      echo '
   <div class="message">
      <span>' . $_SESSION['success'] . '</span>
      <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
   </div>
   ';
      unset($_SESSION['success']);
   }
   ?>

   <section class="home">

      <div class="swiper home-slider">

         <div class="swiper-wrapper">

            <!-- SLIDE 1 -->

            <div class="swiper-slide slide">

               <div class="image">
                  <a href="category.php?category=tshirt">
                     <img src="images/Corosol.1.avif" alt="">
                  </a>
               </div>



            </div>


            <!-- SLIDE 2 -->

            <div class="swiper-slide slide">

               <div class="image">
                  <a href="category.php?category=shirt">
                     <img src="images/corosol2._fixjpg.jpg" alt="">
                  </a>
               </div>



            </div>


            <!-- SLIDE 3 -->

            <div class="swiper-slide slide">

               <div class="image">
                  <a href="category.php?category=shirt">
                     <img src="images/corosol3._fixjpg.jpg" alt="">
                  </a>
               </div>



            </div>


            <!-- SLIDE 4 -->

            <div class="swiper-slide slide">

               <div class="image">
                  <a href="category.php?category=tshirt">
                     <img src="images/corosol4_fix.jpg" alt="">
                  </a>
               </div>



            </div>

         </div>

         <div class="swiper-pagination"></div>

      </div>

   </section>

   <section class="top-features">

      <div class="feature-box">
         <i class="fas fa-hand-holding-usd"></i>
         <p><strong>10% Cashback</strong><br>on all App orders</p>
      </div>

      <div class="feature-box">
         <i class="fas fa-box-open"></i>
         <p><strong>30 days Easy Returns</strong><br>& Exchanges</p>
      </div>

      <div class="feature-box">
         <i class="fas fa-truck"></i>
         <p><strong>Free &</strong><br>Fast Shipping</p>
      </div>

   </section>


   <section class="category">

      <h1 class="heading">Shop by Category</h1>

      <div class="category-grid">

         <a href="category.php?category=tshirt" class="category-card">
            <img src="images/cat-tshirt_fixed.jpg" alt="">
            <div class="category-name">T-Shirts</div>
         </a>

         <a href="category.php?category=premium" class="category-card">
            <img src="images/cat-outerwear_fixed.jpg" alt="">
            <div class="category-name">Premium Outwear</div>
         </a>

         <a href="category.php?category=jacket" class="category-card">
            <img src="images/jacket_fixed.jpg" alt="">
            <div class="category-name">Jackets</div>
         </a>

         <a href="category.php?category=shirt" class="category-card">
            <img src="images/cat-shirts_fixed.jpg" alt="">
            <div class="category-name">Shirts</div>
         </a>

         <a href="category.php?category=pant" class="category-card">
            <img src="images/cat-pants_fixed.jpg" alt="">
            <div class="category-name">Pants</div>
         </a>

         <a href="category.php?category=accessories" class="category-card">
            <img src="images/cat-accessories_fixed.jpg" alt="">
            <div class="category-name">Accessories</div>
         </a>

      </div>

   </section>


   <section class="new-arrivals">

      <h1 class="heading">New Arrivals</h1>

      <div class="arrival-container">

         <?php
         $select_new_arrivals = $conn->prepare("SELECT * FROM products WHERE is_new_arrival = 1 ORDER BY id DESC LIMIT 8");
         $select_new_arrivals->execute();

         if ($select_new_arrivals->rowCount() > 0) {
            while ($fetch_product = $select_new_arrivals->fetch(PDO::FETCH_ASSOC)) {
         ?>

               <div class="arrival-card">

                  <div class="image-box">

                     <?php
                     if ($fetch_product['is_new_arrival'] == 1) {
                        echo '<span class="new-badge">NEW</span>';
                     }
                     ?>

                     <a href="quick_view.php?pid=<?= $fetch_product['id']; ?>">

                        <img src="uploaded_img/<?= $fetch_product['image_01']; ?>">
                     </a>

                     <div class="product-actions">

                        <a href="quick_view.php?pid=<?= $fetch_product['id']; ?>" class="action-btn">
                           Quick View
                        </a>

                        <form action="" method="post" class="cart-form" id="cartForm<?= $fetch_product['id']; ?>">
                           <input type="hidden" name="pid" value="<?= $fetch_product['id']; ?>">
                           <input type="hidden" name="name" value="<?= $fetch_product['name']; ?>">
                           <input type="hidden" name="price" value="<?= $fetch_product['price']; ?>">
                           <input type="hidden" name="image" value="<?= $fetch_product['image_01']; ?>">
                           <input type="hidden" name="qty" value="1">

                           <button type="submit" name="add_to_cart" class="action-btn">
                              Add Cart
                           </button>
                        </form>

                     </div>

                  </div>
                  <!-- SIZE OPTIONS -->

                  <div class="size-options">

                     <input type="radio" name="size" value="S" id="s<?= $fetch_product['id']; ?>" form="cartForm<?= $fetch_product['id']; ?>">
                     <label for="s<?= $fetch_product['id']; ?>">S</label>

                     <input type="radio" name="size" value="M" id="m<?= $fetch_product['id']; ?>" form="cartForm<?= $fetch_product['id']; ?>">
                     <label for="m<?= $fetch_product['id']; ?>">M</label>

                     <input type="radio" name="size" value="L" id="l<?= $fetch_product['id']; ?>" form="cartForm<?= $fetch_product['id']; ?>">
                     <label for="l<?= $fetch_product['id']; ?>">L</label>

                     <input type="radio" name="size" value="XL" id="xl<?= $fetch_product['id']; ?>" form="cartForm<?= $fetch_product['id']; ?>">
                     <label for="xl<?= $fetch_product['id']; ?>">XL</label>

                  </div>

                  <div class="info">

                     <h3><?= $fetch_product['name']; ?></h3>

                     <div class="price">Rs. <?= $fetch_product['price']; ?></div>




                  </div>

               </div>

         <?php
            }
         }
         ?>

      </div>

   </section>


   <section class="home-products">

      <h1 class="heading">Latest products</h1>

      <div class="swiper products-slider">

         <div class="swiper-wrapper">

            <?php
            $select_products = $conn->prepare("SELECT * FROM products ORDER BY id DESC LIMIT 6");
            $select_products->execute();

            if ($select_products->rowCount() > 0) {
               while ($fetch_product = $select_products->fetch(PDO::FETCH_ASSOC)) {
            ?>

                  <div class="swiper-slide slide">

                     <form action="" method="post" class="cart-form">

                        <!-- hidden inputs -->

                        <a href="quick_view.php?pid=<?= $fetch_product['id']; ?>">
                           <img src="uploaded_img/<?= $fetch_product['image_01']; ?>">
                        </a>

                        <div class="name"><?= $fetch_product['name']; ?></div>
                        <div class="price">Rs. <?= $fetch_product['price']; ?></div>


                     </form>

                  </div>


            <?php
               }
            }
            ?>

         </div>

         <div class="swiper-pagination"></div>

      </div>

   </section>

   <?php include 'components/footer.php'; ?>

   <script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>
   <script src="js/script.js"></script>

   <script>
      new Swiper(".home-slider", {
         loop: true,
         spaceBetween: 20,
         autoplay: {
            delay: 4000
         },
         pagination: {
            el: ".swiper-pagination",
            clickable: true
         }
      });


      let productSwiper = new Swiper(".products-slider", {
         loop: true,
         spaceBetween: 20,
         speed: 7000,

         autoplay: {
            delay: 0,
            disableOnInteraction: false,
         },

         allowTouchMove: true,

         pagination: {
            el: ".swiper-pagination",
            clickable: true
         },

         breakpoints: {
            550: {
               slidesPerView: 2
            },
            1024: {
               slidesPerView: 3
            }

         }

      });

      let slider = document.querySelector(".products-slider");

      slider.addEventListener("mouseenter", () => {
         productSwiper.autoplay.stop();
      });

      slider.addEventListener("mouseleave", () => {
         productSwiper.autoplay.start();
      });

   </script>
   <script>
     window.onload = function() {
   setTimeout(() => {
      let msgs = document.querySelectorAll('.message');

      msgs.forEach(msg => {
         msg.style.transition = "opacity 0.5s";
         msg.style.opacity = "0";

         setTimeout(() => {
            msg.remove();
         }, 500);
      });

   }, 3000);
};
   </script>
</body>


</html>