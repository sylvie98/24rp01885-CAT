<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['role'])) {
    header("Location: index.php");
    exit();
}

$role = $_SESSION['role'];
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo ucfirst($role); ?> Dashboard</title>
  <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="#">
      <?php echo ucfirst($role); ?> dashboard
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <?php if ($role == 'admin'): ?>
          <li class="nav-item">
            <a class="nav-link" href="View_book.php">List of book</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="book.php">Books</a>
          </li>
        <?php else: ?>

          <li class="nav-item">
            <a class="nav-link" href="#">Borrowed Books</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="available_book.php">Available Books</a>
          </li>
        <?php endif; ?>
      </ul>

      <span class="navbar-text me-3">
        Hello, <?php echo $username; ?>
      </span>
      <a href="logout.php" class="btn btn-outline-light">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
 
  <h3>Welcome to your dashboard, <?php echo ucfirst($role); ?>!</h3>
</div>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
