<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
require_once '../config.php';

if (!isset($_GET['id'])) {
    header("Location: orders.php");
    exit;
}

$order_id = $_GET['id'];

// Get Order Info
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    die("الطلب غير موجود");
}

// Get Order Items
$stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->execute([$order_id]);
$items = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تفاصيل الطلب #<?php echo $order_id; ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="admin-header">
        <div class="container">
            <h2>لوحة التحكم - تفاصيل الطلب</h2>
        </div>
    </div>

    <div class="container admin-container">
        <div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <div style="display: flex; justify-content: space-between; margin-bottom: 20px;">
                <h1>طلب #<?php echo $order_id; ?></h1>
                <a href="orders.php" class="btn btn-secondary">عودة للطلبات</a>
            </div>

            <div style="margin-bottom: 2rem; border-bottom: 1px solid #eee; padding-bottom: 1rem;">
                <h3>معلومات العميل</h3>
                <p><strong>الاسم:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
                <p><strong>الهاتف:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
                <p><strong>العنوان:</strong> <?php echo nl2br(htmlspecialchars($order['address'])); ?></p>
                <p><strong>تاريخ الطلب:</strong> <?php echo $order['order_date']; ?></p>
            </div>

            <h3>المنتجات المطلوبة</h3>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>المنتج</th>
                        <th>السعر</th>
                        <th>الكمية</th>
                        <th>الإجمالي</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                            <td><?php echo number_format($item['price'], 2); ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td><?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="3" style="text-align: left; font-weight: bold;">المجموع الكلي:</td>
                        <td style="font-weight: bold;"><?php echo number_format($order['total_price'], 2); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
