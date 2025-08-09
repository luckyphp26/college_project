  <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jaipuri Nut Co. - Home</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link rel="stylesheet" href="stylee.css">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-light" style="background-color: #f5f0e6;">
    <a class="navbar-brand" href="index.php">
      <img style="height:150px;padding-left: 0%;" src="images/jaipurinuts-removebg-preview.png" alt="Jaipuri Nut Co. Logo">
     
    </a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav mr-auto">
        <li class="nav-item active">
          <a class="nav-link" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="products.php">Products</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="contact.php">Contact Us</a>
        </li>
            </li>
        <li class="nav-item">
          <a class="nav-link" href="special.php">special offer</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="cart.html" onclick="viewCart()">
            <i class="fas fa-shopping-cart"></i>
            <span id="cart-count" class="badge badge-pill badge-dark">0</span>
          </a>
        </li>
      </ul>
      <form class="form-inline my-2 my-lg-0 position-relative" onsubmit="return false;">
        <input id="searchInput" class="form-control mr-sm-2" type="search" placeholder="Search products..." aria-label="Search" autocomplete="off" oninput="showSuggestions(this.value)">
        <ul id="suggestions" class="list-group"></ul>
      </form>
    </div>
  </nav>