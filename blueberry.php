<?php
require_once('header.php');
?>
<div class="container mt-4">
  <div class="row">
    <!-- Product Image -->
    <div class="col-md-5">
      <img src="images/blueberries.jpg" alt="Blueberries" class="product-img">
    </div>
    <!-- Product Info -->
    <div class="col-md-7">
      <h3 style="font-weight: bolder;">Premium Blueberries (200g Pack)</h3>
      <span class="badge bg-success">4.5 ★ 320 Ratings & 85 Reviews</span>
      <p class="mt-2 price">₹149 <span class="old-price">₹899</span> <span class="offer-tag">33% off</span></p>
      <p style="font-weight: bold;">Jaipuri Nuts & Co. offers premium dried blueberries, handpicked for their sweet-tart flavor and chewy texture. Sourced from trusted farms, these antioxidant-rich fruits are perfect for snacking, baking, or gifting. Hygienically packed to ensure freshness, they deliver quality and health in every delicious bite.</p>

      <!-- Offers -->
      <h6>Available Offers</h6>
      <ul>
        <li>Bank Offer: 5% cashback on Axis Bank Credit Card</li>
        <li>Buy 2 & Get Extra 10% Off</li>
        <li>Free Shipping on Orders Above ₹1000</li>
      </ul>

      <!-- Delivery -->
      <div class="mt-3">
        <label for="pincode">Enter Delivery Pincode:</label>
        <div class="input-group w-50">
          <input type="text" class="form-control" placeholder="Enter Pincode" id="pincode">
          <button class="btn btn-outline-primary">Check</button>
        </div>
        <p class="text-success mt-2">Delivery by 1 Aug, Friday if ordered before 9 AM</p>
      </div>

    <button class="btn btn-sm btn-outline-dark" onclick="addToCart('Blueberries', 149)">Add to Cart</button>
      </div>
    </div>
  </div>
</div>
<?php
require_once('header.php');
?>

    <script>
  document.addEventListener("DOMContentLoaded", () => {
    updateCartCount();
  });

  function addToCart(productName, price) {
    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    // Check if item already exists
    const existingItem = cart.find(item => item.name === productName);
    if (existingItem) {
      existingItem.quantity += 1;
    } else {
      cart.push({ name: productName, price: price, quantity: 1 });
    }

    localStorage.setItem("cart", JSON.stringify(cart));
    updateCartCount();
    alert(`${productName} added to cart!`);
  }

  function updateCartCount() {
    const cart = JSON.parse(localStorage.getItem("cart")) || [];
    const count = cart.reduce((total, item) => total + item.quantity, 0);
    document.getElementById("cart-count").textContent = count;
  }

  function viewCart() {
    window.location.href = 'cart.html';
  }

</script>

  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  
  

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php
require_once('footer.php');
?>
