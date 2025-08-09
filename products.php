<?php
require_once('header.php');
?>
<h2 style="text-align: center;text-transform:uppercase;color: burlywood; margin-top: 40px; margin-bottom: 20px;">Featured Products</h2>
 <div class="card-deck">
    <div class="card">
      <a href="cashew.html">
      <img src="images/CASHWES.png" class="card-img-top" alt="Cashews" >
      <div class="card-body">
        <h5 class="card-title">CASHWES</h5>
        </a>
        <p class="card-text">Cashews are buttery, mildly sweet nuts loved for their creamy texture...</p>
       
        <button class="btn btn-sm btn-outline-dark" onclick="addToCart('CASHWES', 200)">Add to Cart</button>
      </div>
    </div>
    <div class="card">
      <a href="almond.php">
      <img src="images/almonds.jpg" class="card-img-top" alt="Almonds">
      <div class="card-body">
        <a href="almond.php">
        <h5 class="card-title">ALMONDS</h5>
        </a>
        <p class="card-text">Almonds are crunchy, nutrient-rich nuts known for their health benefits...</p>
        <button class="btn btn-sm btn-outline-dark" onclick="addToCart('ALMONDS', 250)">Add to Cart</button>
      </div>
    </div>
    <div class="card">
      <a href="pistas.html">
      <img src="images/Gemini_Generated_Image_itduhaitduhaitdu.png" class="card-img-top" alt="Pistachios">
      <div class="card-body">
        <h5 class="card-title">PISTAS</h5>
        </a>
        <p class="card-text">Pistachios are vibrant green nuts with a distinctive flavor...</p>
        <button class="btn btn-sm btn-outline-dark" onclick="addToCart('PISTAS', 180)">Add to Cart</button>
      </div>
    </div>
  </div>
  

  <div class="card-deck">
    <div class="card">
    <a href="apricot.html">
      <img src="images/apricot.png" class="card-img-top" alt="apricot">
      <div class="card-body">
        <h5 class="card-title">APRICOT</h5>
        </a>
        <p class="card-text">Apricots: Small, yellow-orange fruits with a soft, sweet-tart flesh. Great fresh, dried, or in desserts, they're rich in Vitamins A & C.</p>
       <button class="btn btn-sm btn-outline-dark" onclick="addToCart('apricot', 399)">Add to Cart</button>
      </div>
    </div>
    <div class="card">
      <a href="chestnuts.php">
      <img src="images/chestnuts.png" class="card-img-top" alt="CHESTNUTS">
      <div class="card-body">
        <h5 class="card-title">CHESTNUTS</h5>
        </a>
        <p class="card-text">Chestnuts: Sweet, earthy nuts, perfect roasted or boiled. Lower in fat, higher in carbs, and rich in Vitamin C.....</p>
      
        <button class="btn btn-sm btn-outline-dark" onclick="addToCart('CHESTNUTS', 350)">Add to Cart</button>
      </div>
    </div>
    <div class="card">
      <a href="walnut.php">
      <img src="images/walnuts.png" class="card-img-top" alt="WALNUTS">
      <div class="card-body">
        <h5 class="card-title">WALNUTS</h5>
        </a>
        <p class="card-text">Walnuts: Earthy, ridged nuts packed with omega-3s and antioxidants. Great for heart and brain health; enjoy as a snack or in dishes.</p>
        <button class="btn btn-sm btn-outline-dark" onclick="addToCart('WALNUTS', 280)">Add to Cart</button>
      </div>
    </div>
  </div>

  <div class="card-deck">
    <div class="card">
      <a href="fig.html">
      <img src="images/figs.jpg" class="card-img-top" alt="FIGS">
      <div class="card-body">
        <h5 class="card-title">FIGS</h5>
        </a>
        <p class="card-text">Figs: Sweet, soft fruits with tiny seeds and a unique texture. Enjoyed fresh or dried, they're rich in fiber and minerals, aiding digestion.</p>
        <button class="btn btn-sm btn-outline-dark" onclick="addToCart('FIGS', 200)">Add to Cart</button>
      </div>
    </div>
    <div class="card">
      <a href="raisen.php">
      <img src="images/raisens.jpg" class="card-img-top" alt="RAISINS">
      <div class="card-body">
        <h5 class="card-title">RAISINS</h5>
      </a>
        <p class="card-text">Raisins: Sweet, chewy, dried grapes. A good source of energy, fiber, and antioxidants....</p>
        <button class="btn btn-sm btn-outline-dark" onclick="addToCart('RAISINS', 150)">Add to Cart</button>
      </div>
    </div>
    <div class="card">
      <a href="dates.php">
      <img src="images/dates.png" class="card-img-top" alt="DATES">
      <div class="card-body">
        <h5 class="card-title">DATES</h5>
        <p class="card-text">Dates: Sweet, chewy fruits; energy-boosting with fiber and potassium. Enjoy fresh or dried...</p>
      </a>
        <button class="btn btn-sm btn-outline-dark" onclick="addToCart('DATES', 180)">Add to Cart</button>
      </div>
    </div>
  </div>
 <div class="card-deck">
    <div class="card">
     
      <img src="images/blueberries.jpg" class="card-img-top" alt="BLUEBERRIES"
      >
      <div class="card-body">
        <h5 class="card-title">BLUEBERRIES</h5>
        <p class="card-text">>Blueberries: Small, sweet-tart berries packed with antioxidants and vitamins. Great for health.....</p>
        <p class="card-text"><small class="text-muted">Last updated 3 mins ago</small></p>
        <button class="btn btn-sm btn-outline-dark" onclick="addToCart('BLUEBERRIES', 200)">Add to Cart</button>
      </div>
    </div>
    <div class="card">
      <img src="images/cranberry.jpg" class="card-img-top" alt="CRANBERRY">
      <div class="card-body">
        <h5 class="card-title">CRANBERRY</h5>
        <p class="card-text">Cranberries: Tart, red, antioxidant-rich berries. Great for urinary health and flavor....</p>
        <p class="card-text"><small class="text-muted">Last updated 3 mins ago</small></p>
        <button class="btn btn-sm btn-outline-dark" onclick="addToCart('CRANBERRY', 150)">Add to Cart</button>
      </div>
    </div>
    <div class="card">
      <img src="images/FOX.jpg" class="card-img-top" alt="FOX">
      <div class="card-body">
        <h5 class="card-title">FOX</h5>
        <p class="card-text">Fox Nuts: Light, crunchy lotus seeds. Nutrient-rich, low-fat snack, great for health....</p>
        <p class="card-text"><small class="text-muted">Last updated 3 mins ago</small></p>
        <button class="btn btn-sm btn-outline-dark" onclick="addToCart('FOX', 180)">Add to Cart</button>
      </div>
    </div>
 </div>
 <div class="card-deck">
    <div class="card">
     
      <img src="images/CHIA.jpg" class="card-img-top" alt="CHIA SEEDS"
      >
      <div class="card-body">
        <h5 class="card-title">CHIA SEEDS</h5>
        <p class="card-text">Chia Seeds: Tiny, nutrient-packed powerhouses of omega-3s, fiber, and protein. Superfood!...</p>
        <p class="card-text"><small class="text-muted">Last updated 3 mins ago</small></p>
        <button class="btn btn-sm btn-outline-dark" onclick="addToCart('CHIA SEEDS', 200)">Add to Cart</button>
      </div>
    </div>
    <div class="card">
        <a href="pumpkin.php">
      <img src="images/PUMPKIN.jpg" class="card-img-top" alt="PUMPKIN SEEDS">
      <div class="card-body">
        <h5 class="card-title">PUMPKIN SEEDS</h5>
        </a>
        <p class="card-text">Pumpkin Seeds: Green, flat, nutrient-dense powerhouses. Rich in magnesium, zinc, and antioxidants....</p>
        
        <button class="btn btn-sm btn-outline-dark" onclick="addToCart('PUMPKIN SEEDS', 150)">Add to Cart</button>
      </div>
    </div>
    <div class="card">
        <a href="watermelon.php">
      <img src="images/WATERMELON.jpg" class="card-img-top" alt="WATERMELON SEEDS">
      <div class="card-body">
        <h5 class="card-title">WATERMELON SEEDS</h5>
        </a>
        <p class="card-text">Watermelon Seeds: Black, crunchy, nutrient-rich seeds. Good source of protein and minerals....</p>
        <button class="btn btn-sm btn-outline-dark" onclick="addToCart('WATERMELON SEEDS', 180)">Add to Cart <a href="cart.html"></a></button>
      </div>
    </div>
 </div>


  </script>
<script>
      
       
        const backToTopButton = document.querySelector('.back-to-top');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                backToTopButton.style.display = 'flex';
            } else {
                backToTopButton.style.display = 'none';
            }
        });

        backToTopButton.addEventListener('click', (e) => {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    </script>
    <script>
  // Load cart count from localStorage on page load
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

  <script>
  // Search products data
  const products = [
    { name: "CASHWES", url: "cashew.php" },
    { name: "ALMONDS", url: "almond.php" },
    { name: "PISTAS", url: "pistas.php" },
    { name: "APRICOT", url: "apricot.php" },
    { name: "CHESTNUTS", url: "chestnuts.php" },
    { name: "WALNUTS", url: "walnut.php" },
    { name: "FIGS", url: "fig.php" },
    { name: "RAISINS", url: "raisen.php" },
    { name: "DATES", url: "dates.php" },
    { name: "BLUEBERRIES", url: "blueberry.php" },
    { name: "CRANBERRY", url: "cranberries.php" },
    { name: "FOX", url: "fox.php" },
    { name: "CHIA SEEDS", url: "chia.php" },
    { name: "PUMPKIN SEEDS", url: "pumpkin.php" },
    { name: "WATERMELON SEEDS", url: "watermelon.php" }
  ];

  function showSuggestions(query) {
    const suggestions = document.getElementById("suggestions");
    suggestions.innerHTML = "";
    if (query.length === 0) {
      suggestions.style.display = "none";
      return;
    }
    const filtered = products.filter(product =>
      product.name.toLowerCase().includes(query.toLowerCase())
    );
    if (filtered.length === 0) {
      suggestions.style.display = "none";
      return;
    }
    filtered.forEach(product => {
      const li = document.createElement("li");
      li.classList.add("list-group-item");
      li.textContent = product.name;
      li.style.cursor = "pointer";
      li.onclick = () => {
        window.location.href = product.url;
      };
      suggestions.appendChild(li);
    });
    suggestions.style.display = "block";
  }
  </script>
<?php
require_once('Footer.php');
?>