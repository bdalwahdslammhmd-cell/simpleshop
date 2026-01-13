<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
require_once '../config.php';

// Fetch products
$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم - المنتجات</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="admin-header">
        <div class="container" style="display: flex; justify-content: space-between; align-items: center;">
            <h2>لوحة التحكم</h2>
            <nav class="admin-nav">
                <a href="index.php" style="color: white; font-weight: bold;">المنتجات</a>
                <a href="orders.php">الطلبات</a>
                <a href="../index.php" target="_blank">عرض المتجر</a>
                <a href="logout.php" style="color: #e74c3c;">تسجيل خروج</a>
            </nav>
        </div>
    </div>

    <div class="container admin-container">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h1>إدارة المنتجات</h1>
            <a href="add_product.php" class="btn">إضافة منتج جديد</a>
        </div>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>الصورة</th>
                    <th>الاسم</th>
                    <th>السعر</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?php echo $product['id']; ?></td>
                        <td><img src="../images/<?php echo htmlspecialchars($product['image']); ?>" width="50"></td>
                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                        <td><?php echo number_format($product['price'], 2); ?></td>
                        <td>
                            <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn" style="padding: 5px 10px; font-size: 0.8rem;">تعديل</a>
                            <a href="delete_product.php?id=<?php echo $product['id']; ?>" class="btn btn-danger delete-confirm" style="padding: 5px 10px; font-size: 0.8rem;">حذف</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script src="../js/script.js"></script>
</body>
</html>
