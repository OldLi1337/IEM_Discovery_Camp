<?php // success.php : the PAYMENT SUCCESSFUL page
session_start();

// Only logged-in users may see this page
if (!isset($_SESSION['valid_user'])) {
    header("Location: login.html");
    exit;
}
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8" />
    <title>My Shop - Thank you</title>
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
        <a href="index.php">Home</a> | <a href="cart.php">Cart</a> |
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
      <!-- ===== Payment Successful START ===== -->
      <h2>Payment successful!</h2>
      <img src="images/success.png" width="100" />
      <p>
        Thank you, <?= htmlspecialchars($_SESSION['valid_user'], ENT_QUOTES, 'UTF-8') ?>.
        Your order is on the way.
      </p>

      <!-- This button takes you back to the home page -->
      <form action="index.php">
        <input type="submit" value="Back to home" />
      </form>
      <!-- ===== Payment Successful END ===== -->
    </main>

    <!-- ===== Footer START ===== -->
    <footer>
      <p>Made by: Your Name</p>
    </footer>
    <!-- ===== Footer END ===== -->

  </body>
</html>
