<?php
session_start();
include 'db.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Your Shopping Cart</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    body { padding-bottom: 100px; }
    .cart-table { margin-top: 30px; }

    .hero-image {
      width: 100%;
      height: 75vh;
      object-fit: cover;
      object-position: center;
      display: block;
    }
    h1 {
        text-align: center;
    }
    body { 
        padding-bottom: 100px; 
    }
    .card {
      margin-bottom: 20px;
    }
  </style>
</head>
<body>
<img src="home.jpg" alt="logo" class="hero-image">


<?php include 'navbar.php'; ?>

<div class="container">
  <h2 class="mt-4">Your Cart</h2>

  <?php
  if (empty($_SESSION['cart'])) {
      echo "<p>Your cart is empty.</p>";
  } else {
      $total_price = 0;

      echo "<table class='table table-bordered cart-table'>";
      echo "<thead class='thead-light'>";
      echo "<tr><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th>Action</th></tr>";
      echo "</thead>";
      echo "<tbody>";

      foreach ($_SESSION['cart'] as $product_id => $quantity) {
          $stmt = $pdo->prepare("SELECT * FROM products WHERE productID = ?");
          $stmt->execute([$product_id]);
          $product = $stmt->fetch(PDO::FETCH_ASSOC);

          if ($product) {
              $name = htmlspecialchars($product['productName']);
              $price = $product['listPrice'];
              $subtotal = $price * $quantity;
              $total_price += $subtotal;

              echo "<tr>";
              echo "<td>{$name}</td>";
              echo "<td>$" . number_format($price, 2) . "</td>";
              echo "<td>{$quantity}</td>";
              echo "<td>$" . number_format($subtotal, 2) . "</td>";
              echo "<td>
                      <form method='post' action='remove_from_cart.php' style='display:inline;'>
                        <input type='hidden' name='product_id' value='{$product_id}'>
                        <button type='submit' class='btn btn-danger btn-sm'>Remove</button>
                      </form>
                    </td>";
              echo "</tr>";
          }
      }

      echo "</tbody>";
      echo "</table>";

      echo "<h4>Total: $" . number_format($total_price, 2) . "</h4>";
      echo "<a href='checkout.php' class='btn btn-success'>Proceed to Checkout</a>";
  }
  ?>
</div>

</body>
</html>
