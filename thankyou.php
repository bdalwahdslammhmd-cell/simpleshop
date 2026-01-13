<?php
include 'includes/header.php';
?>

<div style="text-align: center; padding: 50px 0;">
    <h1 style="color: #27ae60;">شكراً لك!</h1>
    <p style="font-size: 1.2rem;">تم استلام طلبك بنجاح.</p>
    <?php if (isset($_GET['order_id'])): ?>
        <p>رقم الطلب: <strong>#<?php echo htmlspecialchars($_GET['order_id']); ?></strong></p>
    <?php endif; ?>
    <br>
    <a href="index.php" class="btn">العودة للرئيسية</a>
</div>

<?php include 'includes/footer.php'; ?>
