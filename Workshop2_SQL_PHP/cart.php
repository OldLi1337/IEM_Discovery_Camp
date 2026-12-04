<?php // cart.php : the SHOPPING CART page. Add and remove products, see the total.
session_start();
include "dbconnect.php";

// Only logged-in users may see this page
if (!isset($_SESSION['valid_user'])) {
    header("Location: login.html");
    exit;
}
$username = $_SESSION['valid_user'];

// The cart is kept in the "cart" table: one row for each product,
// with the username, the product_id and the quantity.

// cart.php?buy=3 : put one more of product 3 in the cart
if (isset($_GET['buy'])) {
    $product_id = (int) $_GET['buy'];   // (int) keeps only the number

    // How many of this product are left in stock?
    $query = "select stock from products where product_id = $product_id";
    $result = $dbcnx->query($query);
    $product = $result->fetch_assoc();
    if (!$product) {
        header("Location: index.php");  // there is no such product
        exit;
    }

    // Is this product already in the cart?
    $query = 'select quantity from cart '
        . "where username = '$username' and product_id = $product_id";
    $result = $dbcnx->query($query);

    if ($result->num_rows > 0) {
        // Yes: add 1 to the quantity, but not more than the stock
        $row = $result->fetch_assoc();
        if ($row['quantity'] < $product['stock']) {
            $query = 'update cart set quantity = quantity + 1 '
                . "where username = '$username' and product_id = $product_id";
            $dbcnx->query($query);
        } else {
            header("Location: cart.php?nostock=1");
            exit;
        }
    } else {
        // No: put it in the cart with quantity 1
        if ($product['stock'] > 0) {
            $query = "insert into cart values ('$username', $product_id, 1)";
            $dbcnx->query($query);
        } else {
            header("Location: cart.php?nostock=1");
            exit;
        }
    }
    header("Location: cart.php");   // open the cart again, without ?buy=
    exit;
}

// cart.php?remove=3 : take product 3 out of the cart
if (isset($_GET['remove'])) {
    $product_id = (int) $_GET['remove'];
    $query = 'delete from cart '
        . "where username = '$username' and product_id = $product_id";
    $dbcnx->query($query);
    header("Location: cart.php");
    exit;
}

// Get everything in this user's cart
$query = "select * from cart where username = '$username'";
$cart = $dbcnx->query($query);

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

      <!-- cart.php?nostock=1 : the user tried to add more than there is in stock -->
      <?php if (isset($_GET['nostock'])): ?>
        <p>Sorry, there are no more of that product in stock.</p>
      <?php endif; ?>

      <?php if ($cart->num_rows == 0): ?>
        <p>Your cart is empty.</p>
        <a href="index.php" class="btn">Continue shopping</a>
      <?php else: ?>
        <table border="1">
          <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
            <th></th>
          </tr>
          <!-- The while loop repeats the row below once for each row of the cart table.
               The "Remove" link tells cart.php which product to take out, for example cart.php?remove=3 -->
          <?php while ($item = $cart->fetch_assoc()): ?>
            <?php
            // Look up the product's name and price in the products table
            $query = 'select * from products where product_id = ' . $item['product_id'];
            $result = $dbcnx->query($query);
            $product = $result->fetch_assoc();
            if (!$product) {
                continue;   // this product is not in the products table (any more)
            }
            $subtotal = $product['price'] * $item['quantity'];
            $total = $total + $subtotal;
            ?>
            <tr>
              <td><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></td>
              <td>$<?= $product['price'] ?></td>
              <td><?= $item['quantity'] ?></td>
              <td>$<?= number_format($subtotal, 2) ?></td>
              <td><a href="cart.php?remove=<?= $item['product_id'] ?>">Remove</a></td>
            </tr>
          <?php endwhile; ?>
          <tr>
            <th>Total</th>
            <th></th>
            <th></th>
            <th>$<?= number_format($total, 2) ?></th>
            <th></th>
          </tr>
        </table>
        <p>
          <a href="index.php" class="btn">Continue shopping</a>
          <a href="payment.php" class="btn">Go to payment</a>
        </p>
      <?php endif; ?>
      <!-- ===== Shopping Cart END ===== -->
    </main>

    <!-- ===== Footer START ===== -->
    <footer>
      <p>Made by: Your Name</p>
      <p>Copyright &copy; 2026 My Shop. All rights reserved.</p>
    </footer>
    <!-- ===== Footer END ===== -->

  </body>
</html>
