<?php
require_once 'config.php';
include 'includes/header.php';

// Handle Remove Item
if (isset($_GET['action']) && $_GET['action'] == 'remove' && isset($_GET['id'])) {
    $id = $_GET['id'];
    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }
    header("Location: cart.php");
    exit;
}

// Handle Update Quantity
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantities'] as $id => $qty) {
        if ($qty > 0) {
            $_SESSION['cart'][$id] = (int)$qty;
        } else {
            unset($_SESSION['cart'][$id]);
        }
    }
    header("Location: cart.php");
    exit;
}

$cart_items = [];
$total_price = 0;

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $ids = implode(',', array_keys($_SESSION['cart']));
    $stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
    $products = $stmt->fetchAll();

    foreach ($products as $product) {
        $product['quantity'] = $_SESSION['cart'][$product['id']];
        $product['subtotal'] = $product['price'] * $product['quantity'];
        $total_price += $product['subtotal'];
        $cart_items[] = $product;
    }
}
?>

<h1>سلة المشتريات</h1>

<?php if (empty($cart_items)): ?>
    <p>السلة فارغة. <a href="index.php">تصفح المنتجات</a></p>
<?php else: ?>
    <form method="post">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>المنتج</th>
                    <th>السعر</th>
                    <th>الكمية</th>
                    <th>الإجمالي</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items as $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td><?php echo number_format($item['price'], 2); ?> ريال</td>
                        <td>
                            <input type="number" name="quantities[<?php echo $item['id']; ?>]" value="<?php echo $item['quantity']; ?>" min="1" class="quantity-input">
                        </td>
                        <td><?php echo number_format($item['subtotal'], 2); ?> ريال</td>
                        <td>
                            <a href="cart.php?action=remove&id=<?php echo $item['id']; ?>" class="btn btn-danger delete-confirm" style="padding: 5px 10px; font-size: 0.8rem;">حذف</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div style="text-align: left; margin-bottom: 20px;">
            <h3>المجموع الكلي: <?php echo number_format($total_price, 2); ?> ريال</h3>
        </div>

        <div style="display: flex; justify-content: space-between;">
            <button type="submit" name="update_cart" class="btn btn-secondary">تحديث السلة</button>
            <a href="checkout.php" class="btn">إتمام الطلب</a>
        </div>
    </form>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
