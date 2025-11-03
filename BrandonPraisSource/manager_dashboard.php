<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'manager') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <style>
        h1 {
      text-align: center;
      text-shadow: 2px 2px 5px grey;
   }
   h2 {
      text-align: center;
   }
   footer{
    text-align: center;
      text-shadow: 2px 2px 5px grey;
      font-size: 32px;
   }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2>Manager Dashboard</h2>
    
    <form action="add_product.php" method="post">
        <div class="mb-3">
            <label for="productID" class="form-label">Product ID</label>
            <input type="text" class="form-control" id="productID" name="productID" required>
        </div>

        <div class="mb-3">
            <label for="categoryID" class="form-label">Category ID 1/2/3</label>
            <input type="text" class="form-control" id="categoryID" name="categoryID" required>
        </div>

        <div class="mb-3">
            <label for="productName" class="form-label">Product Name</label>
            <input type="text" class="form-control" id="productName" name="productName" required>
        </div>
        
        <div class="mb-3">
            <label for="listPrice" class="form-label">List Price</label>
            <input type="text" class="form-control" id="listPrice" name="listPrice" required>
        </div>
        
        <div class="mb-3">
            <label for="quantityInStock" class="form-label">Quantity</label>
            <input type="text" class="form-control" id="quantityInStock" name="quantityInStock" required>
        </div>

        <button type="submit" class="btn btn-primary">Insert product</button>
    </form>
</div>
<a href="index.php">View home page</a>

</body>
</html>