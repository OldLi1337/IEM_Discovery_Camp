<?php // index.php : the HOME page. The products come from the database.
session_start();
include "dbconnect.php";

// Get all the products from the "products" table
$query = 'select * from products';
$result = $dbcnx->query($query);
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8" />
    <title>My Shop - Home</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <!-- ===== Header START ===== -->
    <header>
      <div id="logo-content">
        <!-- Logo -->
        <img id="logo-img" src="images/logo.png"/>
        <!-- Website Title -->
        <h1>My Shop</h1>
      </div>
      <!-- Welcome Message -->
      <p id="welcome-message">Welcome! Pick something you like.</p>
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
      <!-- ===== Product Section START ===== -->
      <!-- One table row for each row of the "products" table in the database.
           To add a product, add a row to that table in phpMyAdmin. -->
      <table border="1">
        <tr>
          <th>Picture</th>
          <th>Product</th>
          <th>Price</th>
          <th>Stock</th>
          <th></th>
        </tr>
        <!-- The while loop repeats the row below once for each product.
             The "Add to cart" link tells cart.php which product to add (its product_id),
             for example cart.php?buy=3 -->
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><img src="images/<?= htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8') ?>" width="120" /></td>
            <td><?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') ?></td>
            <td>$<?= $row['price'] ?></td>
            <td><?= $row['stock'] ?></td>
            <?php if ($row['stock'] > 0): ?>
              <td><a href="cart.php?buy=<?= $row['product_id'] ?>">Add to cart</a></td>
            <?php else: ?>
              <td>Sold out</td>
            <?php endif; ?>
          </tr>
        <?php endwhile; ?>
      </table>
      <!-- ===== Product Section END ===== -->
    </main>
    <!-- ===== Footer START ===== -->
    <footer>
      <p>Made by: Your Name</p>
      <p>Copyright &copy; 2026 My Shop. All rights reserved.</p>
    </footer>
    <!-- ===== Footer END ===== -->

  </body>
</html>