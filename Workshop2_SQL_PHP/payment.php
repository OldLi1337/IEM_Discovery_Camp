<?php // payment.php : the PAYMENT page. It lists the products to pay for.
session_start();
include "dbconnect.php";

// Only logged-in users may see this page
if (!isset($_SESSION['valid_user'])) {
    header("Location: login.html");
    exit;
}

// The first time, start with an empty cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// The "Pay now" button sends the form back to this page
if (isset($_POST['pay'])) {
    // Take 1 off the stock of every product in the cart.
    // A product that is in the cart twice loses 2.
    foreach ($_SESSION['cart'] as $id) {
        $query = 'update products set stock = stock - 1 '
            . "where id = $id and stock > 0";
        $dbcnx->query($query);
    }
    $_SESSION['cart'] = array();   // empty the cart
    $dbcnx->close();
    header("Location: success.php");
    exit;
}

$total = 0;   // the total price, added up in the table below
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8" />
    <title>My Shop - Payment</title>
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
      <!-- ===== Payment START ===== -->
      <h2>Payment</h2>
      <?php if (count($_SESSION['cart']) == 0): ?>
        <p>There is nothing to pay for yet.</p>
        <p><a href="index.php">Go shopping</a></p>
      <?php else: ?>
        <p>Please check your order:</p>
        <table border="1">
          <tr>
            <th>Product</th>
            <th>Price</th>
          </tr>
          <!-- The foreach loop repeats the row below once for each product in the cart -->
          <?php foreach ($_SESSION['cart'] as $id): ?>
            <?php
            // Look up the product in the database
            $query = "select * from products where id = $id";
            $result = $dbcnx->query($query);
            $row = $result->fetch_assoc();
            if (!$row) {
                continue;   // this product is not in the database (any more)
            }
            $total = $total + $row['price'];
            ?>
            <tr>
              <td><?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') ?></td>
              <td>$<?= $row['price'] ?></td>
            </tr>
          <?php endforeach; ?>
          <tr>
            <th>Total</th>
            <th>$<?= number_format($total, 2) ?></th>
          </tr>
        </table>
        <!-- The "Pay now" button sends the form to payment.php (this page),
             which lowers the stock and then opens success.php -->
        <form action="payment.php" method="POST">
          <p><input type="submit" name="pay" value="Pay now" /></p>
        </form>
      <?php endif; ?>
      <!-- ===== Payment END ===== -->
    </main>

    <!-- ===== Footer START ===== -->
    <footer>
      <p>Made by: Your Name</p>
      <p>Copyright &copy; 2026 My Shop. All rights reserved.</p>
    </footer>
    <!-- ===== Footer END ===== -->

  </body>
</html>
