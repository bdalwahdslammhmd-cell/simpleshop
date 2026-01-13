<?php
require_once 'config.php';
include 'includes/header.php';

// Fetch products from database
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll();
?>

<div class="hero">
    <h1>مرحباً بكم في متجر محمد </h1>
    <p>شعارنا أفضل المنتجات بأفضل الأسعار </p>
</div>

<h2>أحدث المنتجات</h2>

<div class="products-grid">
    <?php if (count($products) > 0): ?>
        <?php foreach ($products as $product): ?>
            <div class="product-card">
                <img src="images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image">
                <div class="product-info">
                    <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p class="product-price"><?php echo number_format($product['price'], 2); ?> ريال</p>
                    <a href="product.php?id=<?php echo $product['id']; ?>" class="btn">عرض التفاصيل</a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>لا توجد منتجات حالياً.</p>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
