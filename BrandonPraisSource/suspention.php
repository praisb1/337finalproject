<?php
session_start();
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Honda Shop</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <style>
    body { 
      padding-bottom: 100px; 
      margin: 0;
    }
    .hero-image {
      width: 100%;
      height: 75vh;
      object-fit: cover;
      object-position: center;
      display: block;
    }
    .card {
      margin-bottom: 20px;
    }
    h2 {
      text-align: center;
      margin-top: 20px;
    }
    h3 {
      text-align: center;
      margin-top: 20px;
    }
  </style>
</head>
<body>

<img src="home.jpg" alt="logo" class="hero-image">

<?php include 'navbar.php'; ?>

<div class="container">
  <h2>Take control of every corner and transform your Honda’s handling with performance suspension upgrades</h2>

  <div class="row">
    <?php
    try {
        $query = "SELECT products.* 
                  FROM products 
                  JOIN categories 
                  ON products.CategoryID = categories.CategoryID
                  WHERE categories.CategoryName = 'suspension';";
        $stmt = $pdo->query($query);

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<div class='col-md-4'>";
            echo "<div class='card'>";
            echo "<div class='card-body'>";
            echo "<h5 class='card-title'>" . htmlspecialchars($row['productName']) . "</h5>";
            echo "<p class='card-text'>Price: $" . htmlspecialchars($row['listPrice']) . "</p>";

            // Add to Cart Form
            echo "<form method='post' action='add_to_cart.php'>";
            echo "<input type='hidden' name='product_id' value='" . htmlspecialchars($row['productID']) . "'>";
            echo "<input type='hidden' name='quantity' value='1'>";
            echo "<button type='submit' class='btn btn-primary btn-block'>Add to Cart</button>";
            echo "</form>";

            echo "</div>";
            echo "</div>";
            echo "</div>";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
    ?>
  </div>
</div>

</body>
</html>
