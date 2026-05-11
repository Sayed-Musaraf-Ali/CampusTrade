<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CampusTrade | Premium Student Marketplace</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
  <nav>
    <a href="?page=home" class="logo">
      <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
      </svg>
      Campus<span>Trade</span>
    </a>
    <ul class="nav-links">
      <li><a href="?page=home">Home</a></li>
      <li><a href="?page=buy">Marketplace</a></li>
      <li><a href="?page=rent">Rentals</a></li>
      <?php if (isset($_SESSION['user'])): ?>
        <li><a href="?page=profile">Dashboard</a></li>
        <li><a href="?page=sell" class="btn-cta">+ List Item</a></li>
        <li><a href="?page=logout" style="color: #ff5e57; font-weight: 700;">Logout</a></li>
      <?php else: ?>
        <li><a href="?page=login" class="btn-cta">Sign In</a></li>
        <li><a href="?page=signup" style="color: var(--primary); font-weight: 700;">Sign Up</a></li>
      <?php endif; ?>
    </ul>
  </nav>
