<?php
if (!isset($pageTitle)) $pageTitle = 'Binti Events';
if (!isset($currentPage)) $currentPage = '';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Beautifully curated event packages, styling and rentals for weddings, birthdays, showers and corporate celebrations in Kenya.">
  <meta name="theme-color" content="#fffbd8">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="icon" type="image/jpeg" href="assets/images/logo.jpeg">
  <link rel="shortcut icon" type="image/jpeg" href="assets/images/logo.jpeg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<header class="site-header">
  <button class="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false" aria-controls="primary-navigation"><span aria-hidden="true"></span><span aria-hidden="true"></span><span aria-hidden="true"></span></button>
  <nav class="main-nav" id="primary-navigation" aria-label="Main navigation">
    <a class="<?= $currentPage==='home'?'active':'' ?>" href="index.php">Home</a>
    <a class="<?= $currentPage==='packages'?'active':'' ?>" href="packages.php">Packages</a>
    <a class="<?= $currentPage==='rentals'?'active':'' ?>" href="rentals.php">Hire</a>
    <a class="<?= $currentPage==='gallery'?'active':'' ?>" href="gallery.php">Gallery</a>
    <a href="index.php#about">About Us</a>
    <a href="index.php#contact">Contact</a>
  </nav>
  <a class="header-book button button-primary" href="booking.php"><span>▦</span> Book Now</a>
</header>