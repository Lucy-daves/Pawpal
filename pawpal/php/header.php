<?php
// php/header.php – Shared header/navbar for all pages
if(!isset($pageTitle)) $pageTitle = "PawPal";
if(!isset($currentPage)) $currentPage = "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link rel="stylesheet" href="css/style.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;700;800&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
</head>
<body>

<!-- Page Loader -->
<div class="page-loader" id="pageLoader">
  <div class="loader-paw">🐾</div>
  <p>Loading PawPal...</p>
</div>

<!-- Navbar -->
<nav class="navbar <?= ($currentPage !== 'home') ? 'scrolled' : '' ?>" id="navbar">
  <div class="nav-container">
    <a href="index.php" class="nav-logo" style="text-decoration:none;">
      <span class="logo-icon">🐾</span>
      <span class="logo-text">PawPal</span>
    </a>
    <ul class="nav-links" id="navLinks">
      <li><a href="index.php" class="nav-link <?= $currentPage==='home'?'active':'' ?>">Home</a></li>
      <li><a href="pets.php" class="nav-link <?= $currentPage==='pets'?'active':'' ?>">Adopt</a></li>
      <li><a href="services.php" class="nav-link <?= $currentPage==='services'?'active':'' ?>">Services</a></li>
      <li><a href="index.php#stories" class="nav-link">Stories</a></li>
      <?php if(isset($_SESSION['user'])): ?>
        <li><a href="php/logout.php" class="nav-btn">Logout</a></li>
        <li><span class="nav-btn nav-btn-fill">Hi, <?= htmlspecialchars($_SESSION['user']['fname']) ?>! 🐾</span></li>
      <?php else: ?>
        <li><a href="login.php" class="nav-btn <?= $currentPage==='login'?'active':'' ?>">Login</a></li>
        <li><a href="register.php" class="nav-btn nav-btn-fill">Sign Up</a></li>
      <?php endif; ?>
    </ul>
    <button class="hamburger" id="hamburger"><span></span><span></span><span></span></button>
  </div>
</nav>
