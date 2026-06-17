<?php
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = $_SESSION['user_id'];
$order_res = $conn->query("SELECT * FROM orders WHERE id = $order_id AND user_id = $user_id");

if ($order_res->num_rows == 0) {
    header("Location: profile.php");
    exit;
}

$order = $order_res->fetch_assoc();
$items_res = $conn->query("
    SELECT i.*, p.name, (SELECT image_path FROM product_images WHERE product_id = p.id LIMIT 1) as image 
    FROM order_items i 
    JOIN products p ON i.product_id = p.id 
    WHERE i.order_id = $order_id
");
?>

<section class="order-details-page" style="padding: 4rem 5%; max-width: 1200px; margin: 0 auto;">
    <h1 style="margin-bottom: 2rem; display: flex; align-items: center; gap: 1rem;">
        <i class="fas fa-file-invoice" style="color: var(--primary-color);"></i> Order Details #KM<?php echo $order_id; ?>
    </h1>

    <div style="display: flex; gap: 3rem; flex-wrap: wrap;">
        <!-- Order Summary -->
        <div style="flex: 2; min-width: 400px; background: #fff; padding: 2.5rem; border-radius: 15px; box-shadow: var(--card-shadow);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h3 style="margin-bottom: 0;">Order Items</h3>
                <span style="font-size: 0.9rem; font-weight: 600; color: var(--light-text);"><?php echo date('M d, Y h:i A', strtotime($order['created_at'])); ?></span>
            </div>

            <div class="items-list">
                <?php while ($item = $items_res->fetch_assoc()): ?>
                    <div class="order-item-row" style="display: flex; gap: 2rem; padding: 1.5rem 0; border-bottom: 1px solid #eee;">
                        <img src="<?php echo $item['image'] ? 'uploads/'.$item['image'] : 'https://placehold.co/80x100?text=Dress'; ?>" style="width: 80px; height: 100px; object-fit: cover; border-radius: 5px;">
                        
                        <div style="flex: 1;">
                            <h4 style="margin-bottom: 0.5rem; font-size: 1.1rem;"><?php echo htmlspecialchars($item['name']); ?></h4>
                            <p style="color: var(--light-text); font-size: 0.9rem;">Size: <?php echo $item['size']; ?> | Qty: <?php echo $item['quantity']; ?></p>
                            <p style="font-weight: 600; color: var(--primary-color); margin-top: 0.5rem;">₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></p>
                        </div>

                        <?php if ($order['status'] == 'Delivered'): ?>
                            <a href="review-product.php?id=<?php echo $item['product_id']; ?>" style="color: var(--primary-color); font-weight: 600; font-size: 0.8rem; height: fit-content; margin-top: auto;">Rate & Review</a>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            </div>

            <div style="margin-top: 2.5rem; padding-top: 2rem; border-top: 2px dashed #eee; text-align: right;">
                <h2 style="font-size: 1.8rem;">Total: ₹<?php echo number_format($order['total_price'], 2); ?></h2>
                <p style="color: #27ae60; font-weight: 700; text-transform: uppercase; margin-top: 0.5rem;"><?php echo $order['status']; ?></p>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div style="flex: 1; min-width: 300px; height: fit-content;">
            <div style="background: #fff; padding: 2rem; border-radius: 15px; box-shadow: var(--card-shadow); margin-bottom: 2rem;">
                <h3 style="margin-bottom: 1.5rem;"><i class="fas fa-truck" style="margin-right: 0.5rem; color: var(--primary-color);"></i> Shipping Address</h3>
                <p style="color: #666; font-size: 0.95rem; line-height: 1.8;"><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></p>
            </div>

            <div style="background: #fff; padding: 2rem; border-radius: 15px; box-shadow: var(--card-shadow);">
                <h3 style="margin-bottom: 1.5rem;"><i class="fas fa-money-bill-wave" style="margin-right: 0.5rem; color: var(--primary-color);"></i> Order Stats</h3>
                <p style="margin-bottom: 0.8rem;"><strong>Method:</strong> <?php echo $order['payment_method_type'] ?: 'COD'; ?></p>
                <p style="margin-bottom: 0.8rem;"><strong>Payment:</strong> <?php echo $order['payment_status']; ?></p>
                <p style="margin-bottom: 0.8rem;"><strong>Order Status:</strong> <span style="color: var(--primary-color); font-weight: 700;"><?php echo $order['status']; ?></span></p>
                
                <?php if($order['booking_deadline']): ?>
                    <div style="margin-top: 1.5rem; padding: 1.5rem; background: #fdf2f2; border-radius: 10px; border: 1px solid #fee2e2;">
                        <p style="color: #ef4444; font-weight: 700; font-size: 0.9rem; margin-bottom: 0.5rem;"><i class="fas fa-clock"></i> Booking Expires In:</p>
                        <div id="booking-timer" style="font-size: 1.8rem; font-weight: 800; color: #b91c1c; font-family: 'Courier New', Courier, monospace; letter-spacing: 1px;">
                            Calculating...
                        </div>
                        <script>
                            function startCountdown(deadlineStr, elementId) {
                                const deadline = new Date(deadlineStr).getTime();
                                
                                function updateTimer() {
                                    const now = new Date().getTime();
                                    const distance = deadline - now;
                                    
                                    if (distance < 0) {
                                        document.getElementById(elementId).innerHTML = "EXPIRED";
                                        document.getElementById(elementId).style.color = "#ef4444";
                                        return;
                                    }

                                    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                                    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                                    
                                    document.getElementById(elementId).innerHTML = 
                                        days + "d " + 
                                        hours.toString().padStart(2, '0') + "h " + 
                                        minutes.toString().padStart(2, '0') + "m " + 
                                        seconds.toString().padStart(2, '0') + "s";
                                }

                                updateTimer();
                                setInterval(updateTimer, 1000);
                            }
                            startCountdown('<?php echo $order['booking_deadline']; ?>', 'booking-timer');
                        </script>
                    </div>
                <?php elseif($order['arrival_time']): ?>
                    <div style="margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid #eee;">
                        <p style="color: #e67e22; font-weight: 700; font-size: 0.9rem;"><i class="fas fa-calendar-check"></i> Estimated Arrival:</p>
                        <p style="font-size: 1.2rem; font-weight: 800; color: #333; margin-top: 0.2rem;"><?php echo htmlspecialchars($order['arrival_time']); ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
