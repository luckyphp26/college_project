 <footer class="footer">
        <div class="footer-container">
            <div class="footer-section footer-about">
                <div class="footer-logo">
                    <img src="images/jaipurinuts-removebg-preview.png" alt="Jaipuri Nuts CO logo"> </div>
                <p>Dry Fruit House brings you a collection of carefully selected foods from India and across the world. <a href="#">[Explore More]</a></p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <div class="footer-section footer-links">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="aboutus.html">About Us</a></li>
                    <li><a href="contact.html">Contact Us</a></li>
                    <li><a href="#">Bulk Ordering</a></li>
                    <li><a href="#">Shopping</a></li>
                </ul>
            </div>

            <div class="footer-section footer-account">
                <h3>Account Info</h3>
                <ul>
                    <li><a href="#">My Account</a></li>
                    <li><a href="privacy.html">Privacy Policy</a></li>
                    <li><a href="return.html">Return Policy</a></li>
                    <li><a href="terms.html">Terms & Conditions</a></li>
                </ul>
            </div>

            <div class="footer-section footer-contact-details">
                <h3>Contact Details</h3>
                <div class="contact-item">
                    <i class="fas fa-building"></i>
                    <p>13/12 Swarn Path MAnsarover Jaipur 302020</p>
                </div>
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <p><a href="mailto:Jaipurinutsco.in">info@Jaipurinutsco.in</a></p>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone-alt"></i>
                    <p><a href="tel:+911234567890">+91-1234567890</a></p>
                </div>
            </div>
        </div>

        <div class="footer-bottom"></div>
            <p>Copyright &copy; 2025 Jaipuri Nuts& Co. All Rights Reserved.</p>
           
        </div>

        <a href="#" class="back-to-top" style="display: none;">
            <i class="fas fa-arrow-up"></i>
        </a>
    </footer>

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

  // Search products data
  const products = [
    { name: "CASHWES", url: "cashew.html" },
    { name: "ALMONDS", url: "almond.html" },
    { name: "PISTAS", url: "pistas.html" },
    { name: "APRICOT", url: "apricot.html" },
    { name: "CHESTNUTS", url: "chestnuts.html" },
    { name: "WALNUTS", url: "walnut.html" },
    { name: "FIGS", url: "fig.html" },
    { name: "RAISINS", url: "raisen.html" },
    { name: "DATES", url: "dates.html" },
    { name: "BLUEBERRIES", url: "blueberry.html" },
    { name: "CRANBERRY", url: "cranberries.html" },
    { name: "FOX", url: "fox.html" },
    { name: "CHIA SEEDS", url: "chia.html" },
    { name: "PUMPKIN SEEDS", url: "pumpkin.html" },
    { name: "WATERMELON SEEDS", url: "watermelon.html" }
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



</body>
</html>
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  
  
</body>
</html>