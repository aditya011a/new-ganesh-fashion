// SAFE NAVBAR
let menuBtn = document.querySelector("#menu-btn");
let userBtn = document.querySelector("#user-btn");
let navbar = document.querySelector(".header .flex .navbar");
let profile = document.querySelector(".header .flex .profile");

if (menuBtn) {
  menuBtn.onclick = () => {
    navbar.classList.toggle("active");
    profile.classList.remove("active");
  };
}

if (userBtn) {
  userBtn.onclick = () => {
    profile.classList.toggle("active");
    navbar.classList.remove("active");
  };
}

window.onscroll = () => {
  if (navbar) navbar.classList.remove("active");
  if (profile) profile.classList.remove("active");
};

// QUICK VIEW IMAGE SWITCH
let mainImage = document.querySelector(".quick-view .main-image img");
let subImages = document.querySelectorAll(".quick-view .sub-image img");

if (mainImage && subImages.length > 0) {
  subImages.forEach((img) => {
    img.onclick = () => {
      mainImage.src = img.src;
    };
  });
}

// CART FORM (YOUR SIZE LOGIC — CLEAN)
document.querySelectorAll(".cart-form").forEach((form) => {
  let clickedButton = null;

  form.querySelectorAll('input[type="submit"]').forEach((btn) => {
    btn.addEventListener("click", function () {
      clickedButton = this.name;
    });
  });

  form.addEventListener("submit", function (e) {
    let selectedSize = this.querySelector('input[type="radio"]:checked');

    if (clickedButton === "add_to_cart") {
      if (!selectedSize) {
        e.preventDefault();
        alert("Please select size!");
        return;
      }

      let existingSize = this.querySelector('input[name="size"]');
      if (existingSize) existingSize.remove();

      let sizeInput = document.createElement("input");
      sizeInput.type = "hidden";
      sizeInput.name = "size";
      sizeInput.value = selectedSize.value;

      this.appendChild(sizeInput);
    }
  });
});

// QUICK VIEW SLIDER SAFE
document.addEventListener("DOMContentLoaded", () => {
  let images = document.querySelectorAll(".thumb");
  let mainImg = document.getElementById("mainImage");
  let imageBox = document.querySelector(".quick-images");
  let leftArrow = document.querySelector(".arrow.left");
  let rightArrow = document.querySelector(".arrow.right");

  if (!images.length || !mainImg) return;

  let index = 0;
  let slider;

  function updateImage() {
    mainImg.src = images[index].src;
    images.forEach((img) => img.classList.remove("active"));
    images[index].classList.add("active");
  }

  function changeImage() {
    index = (index + 1) % images.length;
    updateImage();
  }

  function startSlider() {
    slider = setInterval(changeImage, 5000);
  }

  function stopSlider() {
    clearInterval(slider);
  }

  startSlider();

  if (imageBox) {
    imageBox.addEventListener("mouseenter", stopSlider);
    imageBox.addEventListener("mouseleave", startSlider);
  }

  if (leftArrow) {
    leftArrow.addEventListener("click", () => {
      index = (index - 1 + images.length) % images.length;
      updateImage();
    });
  }

  if (rightArrow) {
    rightArrow.addEventListener("click", () => {
      index = (index + 1) % images.length;
      updateImage();
    });
  }
});