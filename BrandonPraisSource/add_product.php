<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require('db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $categoryID = $_POST['categoryID'];
        $productName = $_POST['productName'];
        $listPrice = $_POST['listPrice'];
        $quantityInStock = $_POST['quantityInStock'];

        $query = 'INSERT INTO products (categoryID, productName, listPrice, quantityInStock)
                  VALUES (:categoryID, :productName, :listPrice, :quantityInStock)';
        $statement = $pdo->prepare($query);
        $statement->bindValue(':categoryID', $categoryID);
        $statement->bindValue(':productName', $productName);
        $statement->bindValue(':listPrice', $listPrice);
        $statement->bindValue(':quantityInStock', $quantityInStock);

        $statement->execute();
        $statement->closeCursor();

        header("Location: manager_dashboard.php");
        exit();
    } catch (PDOException $e) {
        echo "Database error: " . $e->getMessage();
        exit();
    }
} else {
    echo "Access Denied: Use the form to submit data.";
    exit();
}
