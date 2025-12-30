<?php
include "connection.php";

// Count how many rows/products are in the cart
$cartQuery = "SELECT COUNT(*) AS total_items FROM buy";
$cartResult = mysqli_query($conn, $cartQuery);
$row = mysqli_fetch_assoc($cartResult);
$totalItems = $row['total_items'] ?? 0;
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Responsive Navbar</title>
  
  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome for Cart Icon -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <!-- Custom Hover CSS -->
  <style>
    .navbar-nav .nav-link {
      transition: all 0.3s ease;
    }

    .navbar-nav .nav-link:hover {
      background-color: #0d6efd; /* Bootstrap primary */
      color: white !important;
      border-radius: 5px;
      padding: 6px 12px;
    }

    .navbar-nav .nav-link:hover .fa-shopping-cart {
      color: white;
    }

    .badge {
      font-size: 0.75rem;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm px-3">
  <a class="navbar-brand fw-bold" href="#">
    JMDStore
  </a>

  <!-- Toggler for mobile -->
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
    <span class="navbar-toggler-icon"></span>
  </button>

  <!-- Navbar Items -->
  <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
    <ul class="navbar-nav align-items-center">
      <li class="nav-item">
        <a class="nav-link" href="index.php">Add Product</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="viewproduct.php">View Product</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="shop.php">Shopit</a>
      </li>
      <li class="nav-item">
        <a class="nav-link position-relative" href="mycart.php">
          <i class="fas fa-shopping-cart"></i>
<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
  <?= $totalItems ?>
  <span class="visually-hidden">items in cart</span>
</span>

        </a>
      </li>
    </ul>
  </div>
</nav>

<!-- Bootstrap JS (for toggler) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
