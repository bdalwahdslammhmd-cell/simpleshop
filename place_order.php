<?php
require_once 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] != 'POST' || empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit;
}

$customer_name = $_POST['customer_name'];
$phone = $_POST['phone'];
$address = $_POST['address'];

// Calculate Total Price
$total_price = 0;
$ids = implode(',', array_keys($_SESSION['cart']));
$stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
$products = $stmt->fetchAll();
$product_map = []; // Map ID to Product Data for easy access

foreach ($products as $product) {
    $product_map[$product['id']] = $product;
    $qty = $_SESSION['cart'][$product['id']];
    $total_price += $product['price'] * $qty;
}

try {
    $pdo->beginTransaction();

    // Insert into orders
    $stmt = $pdo->prepare("INSERT INTO orders (customer_name, phone, address, total_price) VALUES (?, ?, ?, ?)");
    $stmt->execute([$customer_name, $phone, $address, $total_price]);
    $order_id = $pdo->lastInsertId();

    // Insert into order_items
    $stmt_item = $pdo->prepare("INSERT INTO order_items (order_id, product_name, price, quantity) VALUES (?, ?, ?, ?)");
    
    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        if (isset($product_map[$product_id])) {
            $product = $product_map[$product_id];
            $stmt_item->execute([$order_id, $product['name'], $product['price'], $quantity]);
        }
    }

    $pdo->commit();
    
    // Clear cart
    unset($_SESSION['cart']);
    
    header("Location: thankyou.php?order_id=" . $order_id);
    exit;

} catch (Exception $e) {
    $pdo->rollBack();
    die("حدث خطأ أثناء معالجة الطلب: " . $e->getMessage());
}
?>
