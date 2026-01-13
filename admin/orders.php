<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
require_once '../config.php';

$stmt = $pdo->query("SELECT * FROM orders ORDER BY order_date DESC");
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم - الطلبات</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="admin-header">
        <div class="container" style="display: flex; justify-content: space-between; align-items: center;">
            <h2>لوحة التحكم</h2>
            <nav class="admin-nav">
                <a href="index.php">المنتجات</a>
                <a href="orders.php" style="color: white; font-weight: bold;">الطلبات</a>
                <a href="../index.php" target="_blank">عرض المتجر</a>
                <a href="logout.php" style="color: #e74c3c;">تسجيل خروج</a>
            </nav>
        </div>
    </div>

    <div class="container admin-container">
        <h1>إدارة الطلبات</h1>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>رقم الطلب</th>
                    <th>اسم العميل</th>
                    <th>التاريخ</th>
                    <th>الإجمالي</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>#<?php echo $order['id']; ?></td>
                        <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                        <td><?php echo $order['order_date']; ?></td>
                        <td><?php echo number_format($order['total_price'], 2); ?></td>
                        <td>
                            <a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn" style="padding: 5px 10px; font-size: 0.8rem;">التفاصيل</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
