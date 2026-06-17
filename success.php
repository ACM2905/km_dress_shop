<?php
include 'includes/header.php';

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$order_res = $conn->query("SELECT * FROM orders WHERE id = $order_id AND user_id = {$_SESSION['user_id']}");

if ($order_res->num_rows == 0) {
    header("Location: index.php");
    exit;
}
?>

<section class="success-page" style="padding: 10rem 5%; text-align: center; background: #fafafa; min-height: 80vh; display: flex; flex-direction: column; justify-content: center; align-items: center;">
    <div style="background: #fff; padding: 4rem; border-radius: 20px; box-shadow: var(--card-shadow); max-width: 600px; width: 100%;">
        <div style="width: 100px; height: 100px; background: #27ae6033; color: #27ae60; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 3rem; margin: 0 auto 2rem;">
            <i class="fas fa-check-circle"></i>
        </div>
        <h1 style="color: #27ae60; font-size: 2.5rem; margin-bottom: 1rem;">Order Placed!</h1>
        <p style="font-size: 1.2rem; color: #555; margin-bottom: 1rem;">Thank you for shopping with KM Dress Shop. Your order <strong>#KM<?php echo $order_id; ?></strong> has been successfully placed.</p>
        
        <?php if (isset($_GET['method']) && $_GET['method'] == 'ONLINE'): ?>
            <div style="background: #fff8e1; border: 1px solid #ffe082; padding: 1rem; border-radius: 10px; margin-bottom: 2rem;">
                <p style="color: #856404; font-weight: 600; font-size: 0.95rem;">
                    <i class="fas fa-clock"></i> We are verifying your UPI payment.
                </p>
                <p style="font-size: 0.85rem; color: #666; margin-top: 0.5rem;">The dress will be officially booked once our team confirms your transaction in the next 1-2 hours.</p>
            </div>
        <?php else: ?>
            <p style="color: var(--light-text); margin-bottom: 3rem;">We will notify you once your package is shipped. You can track your order status in your profile.</p>
        <?php endif; ?>

        <div style="display: flex; gap: 1.5rem; justify-content: center;">
            <a href="products.php" class="btn btn-primary" style="padding: 0.8rem 2rem;">Continue Shopping</a>
            <a href="profile.php" class="btn" style="padding: 0.8rem 2rem; background: #eee; color: #333;">View Order</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
