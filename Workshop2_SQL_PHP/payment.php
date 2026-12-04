<?php // payment.php : the PAYMENT page. It lists the products to pay for.
session_start();
include "dbconnect.php";

// Only logged-in users may see this page
if (!isset($_SESSION['valid_user'])) {
    header("Location: login.html");
    exit;
}
$username = $_SESSION['valid_user'];

$message = '';   // a message to show on the page if the payment cannot go ahead

// The "Pay now" button sends the form back to this page
if (isset($_POST['pay'])) {
    // 1. Read this user's cart and check there is enough stock of everything
    $query = "select * from cart where username = '$username'";
    $cart = $dbcnx->query($query);
    $items = array();   // the products to pay for
    $total = 0;
    while ($item = $cart->fetch_assoc()) {
        $query = 'select * from products where product_id = ' . $item['product_id'];
        $result = $dbcnx->query($query);
        $product = $result->fetch_assoc();
        if (!$product) {
            continue;   // this product is not in the products table (any more)
        }
        if ($item['quantity'] > $product['stock']) {
            $message = 'Sorry, there are only ' . $product['stock'] . ' of '
                . $product['name'] . ' left. Please change your cart.';
        }
        $item['price'] = $product['price'];
        $items[] = $item;
        $total = $total + $product['price'] * $item['quantity'];
    }
    $total = round($total, 2);

    if ($message == '' && count($items) > 0) {
        // 2. Make a new order. The database gives it the next order_id.
        $query = 'insert into orders (username, total) '
            . "values ('$username', $total)";
        $dbcnx->query($query);
        $order_id = $dbcnx->insert_id;   // the order_id the database just gave

        // 3. Put each product into order_items, and take it off the stock
        foreach ($items as $item) {
            $product_id = $item['product_id'];
            $quantity = $item['quantity'];
            $price = $item['price'];

            $query = 'insert into order_items '
                . "values ($order_id, $product_id, $quantity, $price)";
            $dbcnx->query($query);

            $query = "update products set stock = stock - $quantity "
                . "where product_id = $product_id";
            $dbcnx->query($query);
        }

        // 4. Empty this user's cart
        $query = "delete from cart where username = '$username'";
        $dbcnx->query($query);

        $dbcnx->close();
        header("Location: success.php?order=$order_id");
        exit;
    }
}

// Get everything in this user's cart, to show on the page
$query = "select * from cart where username = '$username'";
$cart = $dbcnx->query($query);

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

      <!-- If something is wrong (for example not enough stock), say so here -->
      <?php if ($message != ''): ?>
        <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
        <p><a href="cart.php">Back to cart</a></p>
      <?php endif; ?>

      <?php if ($cart->num_rows == 0): ?>
        <p>There is nothing to pay for yet.</p>
        <p><a href="index.php">Go shopping</a></p>
      <?php else: ?>
        <p>Please check your order:</p>
        <table border="1">
          <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
          </tr>
          <!-- The while loop repeats the row below once for each row of the cart table -->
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
            </tr>
          <?php endwhile; ?>
          <tr>
            <th>Total</th>
            <th></th>
            <th></th>
            <th>$<?= number_format($total, 2) ?></th>
          </tr>
        </table>
        <!-- The "Pay now" button sends the form to payment.php (this page),
             which saves the order, lowers the stock, empties the cart
             and then opens success.php -->
        <form action="payment.php" method="POST">
          <input type="submit" name="pay" value="Pay now" class="btn" />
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
