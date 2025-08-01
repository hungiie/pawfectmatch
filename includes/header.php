<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>PawfectMatch</title>
  <link rel="stylesheet" href="http://localhost/pawfect_match/assets/css/style.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="/pawfect_match/assets/js/script.js"></script>
</head>
<body>
  <header>
    <div class="nav-container">
      <div class="logo">
        <a href="/pawfect_match/index.php">
          <img src="/pawfect_match/assets/images/logo.png" alt="PawfectMatch">
        </a>
      </div>
      <nav>
        <ul>
          <li><a href="/pawfect_match/index.php">Home</a></li>
          <li><a href="/pawfect_match/views/browse.php">Browse Pets</a></li>

          <!-- Check if the user is logged in. -->
          <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="/pawfect_match/views/profile.php">My Profile</a></li>
            <li><a href="/pawfect_match/scripts/logout.php">Sign Out (<?php echo $_SESSION['username']; ?>)</a></li>
          <?php else: ?>
            <li><a href="/pawfect_match/views/register.php">Sign Up</a></li>
            <li><a href="/pawfect_match/views/login.php">Sign In</a></li>
          <?php endif; ?>
        </ul>
      </nav>
    </div>
  </header>
