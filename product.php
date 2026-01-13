<?php
require_once 'config.php';
include 'includes/header.php';

// Check if ID is set
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    echo "<p>المنتج غير موجود.</p>";
    include 'includes/footer.php';
    exit;
}

// Handle Add to Cart
$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] += $quantity;
    } else {
        $_SESSION['cart'][$id] = $quantity;
    }
    
    $message = "تمت إضافة المنتج للسلة بنجاح!";
    // Refresh to update cart count in header
    echo "<meta http-equiv='refresh' content='1'>";
}
?>

<div class="product-details">
    <img src="images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
    <div class="details-content">
        <h1><?php echo htmlspecialchars($product['name']); ?></h1>
        <p class="product-price"><?php echo number_format($product['price'], 2); ?> ريال</p>
        <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
        
        <br>
        
        <?php if ($message): ?>
            <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 10px;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <label for="quantity">الكمية:</label>
                <input type="number" name="quantity" id="quantity" value="1" min="1" class="form-control" style="width: 100px; display: inline-block;">
            </div>
            <button type="submit" name="add_to_cart" class="btn">إضافة للسلة</button>
            <a href="index.php" class="btn btn-secondary">عودة للمتجر</a>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
