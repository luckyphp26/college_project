<?php
require_once('header.php');
?>

<!-- Carousel Section -->
<div id="carouselExampleFade" class="carousel slide carousel-fade" data-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <a href="products.php"><img src="images/banner.png" class="d-block w-100" alt="Banner"></a>
    </div>
    <div class="carousel-item">
      <a href="products.php"><img src="images/Real Resto Reviews.png" class="d-block w-100" alt="Banner"></a>
    </div>
    <div class="carousel-item">
      <a href="products.php"><img src="images/Real Resto Reviews2.png" class="d-block w-100" alt="Banner"></a>
    </div>
  </div>
  <a class="carousel-control-prev" href="#carouselExampleFade" role="button" data-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </a>
  <a class="carousel-control-next" href="#carouselExampleFade" role="button" data-slide="next">
    <span class="carousel-control-next-icon"></span>
  </a>
</div>
<!-- Featured Products Heading -->
<h2 style="text-align: center; text-transform: uppercase; color: burlywood; margin-top: 40px; margin-bottom: 20px;">
  Featured Products
</h2>

<!-- Product Card Decks -->
<div class="card-deck">
  <div class="card">
    <a href="cashew.php">
      <img src="images/CASHWES.png" class="card-img-top" alt="Cashews">
      <div class="card-body">
        <h5 class="card-title">CASHWES</h5>
        <p class="card-text">Cashews are buttery, mildly sweet nuts loved for their creamy texture...</p>
        <button class="btn btn-sm btn-outline-dark" onclick="addToCart('CASHWES', 200)">Add to Cart</button>
      </div>
    </a>
  </div>
  <div class="card">
    <a href="almond.php">
      <img src="images/almonds.jpg" class="card-img-top" alt="Almonds">
      <div class="card-body">
        <h5 class="card-title">ALMONDS</h5>
        <p class="card-text">Almonds are crunchy, nutrient-rich nuts known for their health benefits...</p>
        <button class="btn btn-sm btn-outline-dark" onclick="addToCart('ALMONDS', 250)">Add to Cart</button>
      </div>
    </a>
  </div>
  <div class="card">
    <a href="pistas.php">
      <img src="images/Gemini_Generated_Image_itduhaitduhaitdu.png" class="card-img-top" alt="Pistachios">
      <div class="card-body">
        <h5 class="card-title">PISTAS</h5>
        <p class="card-text">Pistachios are vibrant green nuts with a distinctive flavor...</p>
        <button class="btn btn-sm btn-outline-dark" onclick="addToCart('PISTAS', 180)">Add to Cart</button>
      </div>
    </a>
  </div>
</div>

<div class="card-deck">
  <div class="card">
    <a href="apricot.php">
      <img src="images/apricot.png" class="card-img-top" alt="apricot">
      <div class="card-body">
        <h5 class="card-title">APRICOT</h5>
        <p class="card-text">Apricots: Small, yellow-orange fruits with a sweet-tart flesh. Rich in Vitamins A & C.</p>
        <button class="btn btn-sm btn-outline-dark" onclick="addToCart('APRICOT', 399)">Add to Cart</button>
      </div>
    </a>
  </div>
  <div class="card">
    <a href="chestnuts.php">
      <img src="images/chestnuts.png" class="card-img-top" alt="CHESTNUTS">
      <div class="card-body">
        <h5 class="card-title">CHESTNUTS</h5>
        <p class="card-text">Chestnuts: Sweet, earthy nuts, perfect roasted or boiled. Lower in fat, higher in carbs.</p>
        <button class="btn btn-sm btn-outline-dark" onclick="addToCart('CHESTNUTS', 350)">Add to Cart</button>
      </div>
    </a>
  </div>
  <div class="card">
    <a href="walnut.php">
      <img src="images/walnuts.png" class="card-img-top" alt="WALNUTS">
      <div class="card-body">
        <h5 class="card-title">WALNUTS</h5>
        <p class="card-text">Walnuts: Earthy, omega-3 rich nuts great for heart and brain health.</p>
        <button class="btn btn-sm btn-outline-dark" onclick="addToCart('WALNUTS', 280)">Add to Cart</button>
      </div>
    </a>
  </div>
</div>

<div class="card-deck">
  <div class="card">
    <a href="fig.php">
      <img src="images/figs.jpg" class="card-img-top" alt="FIGS">
      <div class="card-body">
        <h5 class="card-title">FIGS</h5>
        <p class="card-text">Figs: Sweet, soft fruits rich in fiber and minerals, aiding digestion.</p>
        <button class="btn btn-sm btn-outline-dark" onclick="addToCart('FIGS', 200)">Add to Cart</button>
      </div>
    </a>
  </div>
  <div class="card">
    <a href="raisen.php">
      <img src="images/raisens.jpg" class="card-img-top" alt="RAISINS">
      <div class="card-body">
        <h5 class="card-title">RAISINS</h5>
        <p class="card-text">Raisins: Sweet, chewy dried grapes. A good source of energy and antioxidants.</p>
        <button class="btn btn-sm btn-outline-dark" onclick="addToCart('RAISINS', 150)">Add to Cart</button>
      </div>
    </a>
  </div>
  <div class="card">
    <a href="dates.php">
      <img src="images/dates.png" class="card-img-top" alt="DATES">
      <div class="card-body">
        <h5 class="card-title">DATES</h5>
        <p class="card-text">Dates: Sweet, chewy fruits with fiber and potassium. Energy boosting.</p>
        <button class="btn btn-sm btn-outline-dark" onclick="addToCart('DATES', 180)">Add to Cart</button>
      </div>
    </a>
  </div>
</div>

<div class="card-deck">
  <div class="card">
    <a href="blueberry.php">
      <img src="images/blueberries.jpg" class="card-img-top" alt="BLUEBERRIES">
      <div class="card-body">
        <h5 class="card-title">BLUEBERRIES</h5>
        <p class="card-text">Blueberries: Sweet-tart berries rich in antioxidants. Great for overall health.</p>
        <button class="btn btn-sm btn-outline-dark" onclick="addToCart('BLUEBERRIES', 200)">Add to Cart</button>
      </div>
    </a>
  </div>
  <div class="card">
    <a href="cranberries.php">
      <img src="images/cranberry.jpg" class="card-img-top" alt="CRANBERRY">
      <div class="card-body">
        <h5 class="card-title">CRANBERRY</h5>
        <p class="card-text">Cranberries: Tart, red berries known for urinary health and antioxidant power.</p>
        <button class="btn btn-sm btn-outline-dark" onclick="addToCart('CRANBERRY', 150)">Add to Cart</button>
      </div>
    </a>
  </div>
  <div class="card">
    <a href="fox.php">
      <img src="images/FOX.jpg" class="card-img-top" alt="FOX">
      <div class="card-body">
        <h5 class="card-title">FOX</h5>
        <p class="card-text">Fox Nuts: Light, crunchy lotus seeds. Low-fat and nutrient-rich snack.</p>
        <button class="btn btn-sm btn-outline-dark" onclick="addToCart('FOX', 180)">Add to Cart</button>
      </div>
    </a>
  </div>
</div>

<div class="card-deck">
  <div class="card">
    <a href="chia.php">
      <img src="images/CHIA.jpg" class="card-img-top" alt="CHIA SEEDS">
      <div class="card-body">
        <h5 class="card-title">CHIA SEEDS</h5>
        <p class="card-text">Chia Seeds: Tiny seeds packed with omega-3s, fiber, and protein.</p>
        <button class="btn btn-sm btn-outline-dark" onclick="addToCart('CHIA SEEDS', 200)">Add to Cart</button>
      </div>
    </a>
  </div>
  <div class="card">
    <a href="pumpkin.php">
      <img src="images/PUMPKIN.jpg" class="card-img-top" alt="PUMPKIN SEEDS">
      <div class="card-body">
        <h5 class="card-title">PUMPKIN SEEDS</h5>
        <p class="card-text">Pumpkin Seeds: Green, flat seeds rich in magnesium and antioxidants.</p>
        <button class="btn btn-sm btn-outline-dark" onclick="addToCart('PUMPKIN SEEDS', 150)">Add to Cart</button>
      </div>
    </a>
  </div>
  <div class="card">
    <a href="watermelon.php">
      <img src="images/WATERMELON.jpg" class="card-img-top" alt="WATERMELON SEEDS">
      <div class="card-body">
        <h5 class="card-title">WATERMELON SEEDS</h5>
        <p class="card-text">Watermelon Seeds: Crunchy black seeds loaded with protein and minerals.</p>
        <button class="btn btn-sm btn-outline-dark" onclick="addToCart('WATERMELON SEEDS', 180)">Add to Cart</button>
      </div>
    </a>
  </div>
</div>

<?php
require_once('footer.php');
?>
