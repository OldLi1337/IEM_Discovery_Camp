<?php // success.php : the PAYMENT SUCCESSFUL page. It shows the order that was just saved.
session_start();
include "dbconnect.php";

// Only logged-in users may see this page
if (!isset($_SESSION['valid_user'])) {
    header("Location: login.html");
    exit;
}
$username = $_SESSION['valid_user'];

// success.php?order=5 : show order number 5
$order_id = 0;
if (isset($_GET['order'])) {
    $order_id = (int) $_GET['order'];   // (int) keeps only the number
}

// Look up the order in the orders table.
// "and username = ..." makes sure people can only see their own orders.
$query = 'select * from orders '
    . "where order_id = $order_id and username = '$username'";
$result = $dbcnx->query($query);
$order = $result->fetch_assoc();

// The products in this order, from the order_items table
$query = "select * from order_items where order_id = $order_id";
$items = $dbcnx->query($query);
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

      <!-- The order that was saved in the orders and order_items tables -->
      <?php if ($order): ?>
        <p>Your order number is <?= $order['order_id'] ?>.</p>
        <table border="1">
          <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
          </tr>
          <!-- The while loop repeats the row below once for each product in the order -->
          <?php while ($item = $items->fetch_assoc()): ?>
            <?php
            // Look up the product's name in the products table
            $query = 'select name from products where product_id = ' . $item['product_id'];
            $result = $dbcnx->query($query);
            $product = $result->fetch_assoc();
            if (!$product) {
                continue;   // this product is not in the products table (any more)
            }
            $subtotal = $item['price'] * $item['quantity'];
            ?>
            <tr>
              <td><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></td>
              <td>$<?= $item['price'] ?></td>
              <td><?= $item['quantity'] ?></td>
              <td>$<?= number_format($subtotal, 2) ?></td>
            </tr>
          <?php endwhile; ?>
          <tr>
            <th>Total</th>
            <th></th>
            <th></th>
            <th>$<?= $order['total'] ?></th>
          </tr>
        </table>
      <?php endif; ?>

      <!-- This button takes you back to the home page -->
      <form action="index.php">
        <input type="submit" value="Back to home" class="btn" />
      </form>
      <!-- ===== Payment Successful END ===== -->
    </main>

    <!-- ===== Footer START ===== -->
    <footer>
      <p>Made by: Your Name</p>
      <p>Copyright &copy; 2026 My Shop. All rights reserved.</p>
    </footer>
    <!-- ===== Footer END ===== -->

  </body>
</html>
