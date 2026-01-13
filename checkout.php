<?php
require_once 'config.php';
include 'includes/header.php';

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit;
}

// Calculate total for display
$total_price = 0;
$ids = implode(',', array_keys($_SESSION['cart']));
$stmt = $pdo->query("SELECT id, price FROM products WHERE id IN ($ids)");
while ($row = $stmt->fetch()) {
    $total_price += $row['price'] * $_SESSION['cart'][$row['id']];
}
?>

<h1>إتمام الطلب</h1>

<div class="checkout-form">
    <p>المجموع الكلي: <strong><?php echo number_format($total_price, 2); ?> ريال</strong></p>
    <br>
    
    <form action="place_order.php" method="post">
        <div class="form-group">
            <label for="customer_name">الاسم الكامل:</label>
            <input type="text" name="customer_name" id="customer_name" required class="form-control">
        </div>

        <div class="form-group">
            <label for="phone">رقم الهاتف:</label>
            <input type="text" name="phone" id="phone" required class="form-control">
        </div>

        <div class="form-group">
            <label for="address">العنوان:</label>
            <textarea name="address" id="address" rows="3" required class="form-control"></textarea>
        </div>

        <button type="submit" class="btn" style="width: 100%;">تأكيد الطلب</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
