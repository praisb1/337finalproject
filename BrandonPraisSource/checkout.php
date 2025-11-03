<?php

session_start();
require('db.php');

if (empty($_SESSION['cart'])) {
    echo "Your cart is empty.";
    exit();
}

if (!isset($_SESSION['user_id'])) {
  echo "You must be logged in to checkout.";
  exit();
}

try {
    $pdo->beginTransaction();
    $userID = $_SESSION['user_id'];
    $insertOrder = $pdo->prepare("INSERT INTO orders (userID, orderDate) VALUES (?, NOW())");
    $insertOrder->execute([$userID]);
    $orderID = $pdo->lastInsertId();

    $insertItem = $pdo->prepare("INSERT INTO order_items (orderID, productID, quantity) VALUES (?, ?, ?)");
    $updateStock = $pdo->prepare("UPDATE products SET quantityInStock = quantityInStock - ? WHERE productID = ? AND quantityInStock >= ?");

    foreach ($_SESSION['cart'] as $productID => $qty) {
        $insertItem->execute([$orderID, $productID, $qty]);

        $updateStock->execute([$qty, $productID, $qty]);
    }

    $pdo->commit();

    $_SESSION['cart'] = [];

    header("Location: cart.php");
    exit();

} catch (PDOException $e) {
    $pdo->rollBack();
    echo "Checkout failed: " . $e->getMessage();
    exit();
}
?>
