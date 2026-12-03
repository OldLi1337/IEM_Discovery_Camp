<?php // cart.php : the SHOPPING CART page. Add and remove products, see the total.
session_start();
include "dbconnect.php";

// Only logged-in users may see this page
if (!isset($_SESSION['valid_user'])) {
    header("Location: login.html");
    exit;
}

// The cart is a list of product ids, kept in the session.
// The first time, start with an empty list.
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// cart.php?buy=3 : put product 3 in the cart
if (isset($_GET['buy'])) {
    $_SESSION['cart'][] = (int) $_GET['buy'];   // (int) keeps only the number
    header("Location: cart.php");               // open the cart again, without ?buy=
    exit;
}

// cart.php?remove=0 : take the first thing out of the cart
if (isset($_GET['remove'])) {
    unset($_SESSION['cart'][$_GET['remove']]);
    header("Location: cart.php");
    exit;
}

$total = 0;   // the total price, added up in the table below
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8" />
    <title>My Shop - Cart</title>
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
      <!-- ===== Shopping Cart START ===== -->
      <h2>Your Shopping Cart</h2>
      <?php if (count($_SESSION['cart']) == 0): ?>
        <p>Your cart is empty.</p>
        <p><a href="index.php">Continue shopping</a></p>
      <?php else: ?>
        <table border="1">
          <tr>
            <th>Product</th>
            <th>Price</th>
            <th></th>
          </tr>
          <!-- The foreach loop repeats the row below once for each product in the cart.
               The "Remove" link tells cart.php which line to remove, for example cart.php?remove=0 -->
          <?php foreach ($_SESSION['cart'] as $i => $id): ?>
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
              <td><a href="cart.php?remove=<?= $i ?>">Remove</a></td>
            </tr>
          <?php endforeach; ?>
          <tr>
            <th>Total</th>
            <th>$<?= number_format($total, 2) ?></th>
            <th></th>
          </tr>
        </table>
        <p>
          <a href="index.php">Continue shopping</a> or
          <a href="payment.php">Go to payment</a>
        </p>
      <?php endif; ?>
      <!-- ===== Shopping Cart END ===== -->
    </main>

    <!-- ===== Footer START ===== -->
    <footer>
      <p>Made by: Your Name</p>
    </footer>
    <!-- ===== Footer END ===== -->

  </body>
</html>
