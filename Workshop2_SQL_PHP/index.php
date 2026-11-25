<?php
session_start();
?>
<html>
  <head>
    <meta charset="UTF-8" />
    <title>My Shop - Home</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <!-- ===== Header START ===== -->
    <header>
      <!-- Logo -->
      <img src="images/logo.png" width="80" />
      <!-- Website Title -->
      <h1>My Shop</h1>
      <!-- Welcome Message -->
      <p>Welcome! Pick something you like.</p>
      <!-- ===== Navigation Bar START ===== -->
      <nav>
        <a href="index.php">Home</a> | <a href="cart.html">Cart</a> |
        <?php if (isset($_SESSION['valid_user'])): ?>
          Welcome, <?= htmlspecialchars($_SESSION['valid_user'], ENT_QUOTES, 'UTF-8') ?>.
          <a href="logout.php">Log out</a>
        <?php else: ?>
          <a href="login.html">Login</a>
        <?php endif; ?>
      </nav>
      <!-- ===== Navigation Bar END ===== -->
    </header>
    <!-- ===== Header END ===== -->
     
    <main>
      <!-- ===== Product Section START ===== -->
      <!-- One row for each product. To add a product, copy a whole row: from <tr> to </tr>. -->
      
      <!-- ===== Product Section END ===== -->
    </main>
    <!-- ===== Footer START ===== -->
    <footer>
      <p>Made by: Your Name</p>
    </footer>
    <!-- ===== Footer END ===== -->

  </body>
</html>