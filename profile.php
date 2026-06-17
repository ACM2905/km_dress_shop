<?php
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_res = $conn->query("SELECT * FROM users WHERE id = $user_id");
$user = $user_res->fetch_assoc();

$orders_res = $conn->query("
    SELECT o.*, (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as item_count 
    FROM orders o 
    WHERE o.user_id = $user_id 
    ORDER BY o.created_at DESC
");
?>

<section class="profile-page" style="padding: 4rem 5%; max-width: 1200px; margin: 0 auto; display: flex; gap: 3rem; flex-wrap: wrap;">
    <!-- Sidebar -->
    <aside style="flex: 1; min-width: 300px; background: #fff; padding: 2rem; border-radius: 15px; box-shadow: var(--card-shadow); height: fit-content; text-align: center;">
        <div style="width: 120px; height: 120px; background: #eee; color: #999; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 3rem; margin: 0 auto 1.5rem;">
            <i class="fas fa-user"></i>
        </div>
        <h2 style="margin-bottom: 0.5rem;"><?php echo htmlspecialchars($user['name']); ?></h2>
        <p style="color: var(--light-text); font-size: 0.9rem; margin-bottom: 1.5rem;"><?php echo htmlspecialchars($user['email']); ?></p>
        
        <div style="text-align: left; padding-top: 1.5rem; border-top: 1px solid #eee;">
            <p style="margin-bottom: 0.8rem;"><i class="fas fa-phone" style="width: 25px; color: var(--primary-color);"></i> <?php echo htmlspecialchars($user['phone']); ?></p>
            <p style="margin-bottom: 0.8rem;"><i class="fas fa-map-marker-alt" style="width: 25px; color: var(--primary-color);"></i> <?php echo nl2br(htmlspecialchars($user['address'])); ?></p>
        </div>

        <a href="logout.php" class="btn btn-primary" style="display: block; width: 100%; margin-top: 2rem; background: #e74c3c; height: 45px; line-height: 25px;">Logout Account</a>
    </aside>

    <!-- Main Content -->
    <div style="flex: 2; min-width: 500px;">
        <h2 style="margin-bottom: 2rem; display: flex; align-items: center; gap: 1rem;">
            <i class="fas fa-shopping-bag" style="color: var(--primary-color);"></i> Your Order History
        </h2>

        <?php if ($orders_res->num_rows > 0): ?>
            <div class="orders-list">
                <?php while ($order = $orders_res->fetch_assoc()): ?>
                    <div class="order-card" style="background: #fff; padding: 2rem; border-radius: 15px; box-shadow: var(--card-shadow); margin-bottom: 1.5rem; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 2rem; position: relative; border-left: 5px solid <?php echo $order['status'] == 'Delivered' ? '#27ae60' : ($order['status'] == 'Cancelled' ? '#e74c3c' : 'var(--primary-color)'); ?>;">
                        <div>
                            <p style="color: var(--light-text); font-size: 0.8rem; font-weight: 600;">#KM<?php echo $order['id']; ?></p>
                            <h3 style="margin: 0.5rem 0; font-size: 1.2rem;">₹<?php echo number_format($order['total_price'], 2); ?></h3>
                            <p style="color: #666; font-size: 0.9rem;"><?php echo date('M d, Y', strtotime($order['created_at'])); ?> | <?php echo $order['item_count']; ?> Items</p>
                            
                            <?php if($order['booking_deadline']): ?>
                                <div id="timer-<?php echo $order['id']; ?>" style="margin-top: 0.5rem; font-size: 0.85rem; font-weight: 700; color: #e74c3c;">
                                    Booking expires in...
                                </div>
                                <script>
                                    (function() {
                                        const deadline = new Date('<?php echo $order['booking_deadline']; ?>').getTime();
                                        const el = document.getElementById('timer-<?php echo $order['id']; ?>');
                                        
                                        function update() {
                                            const now = new Date().getTime();
                                            const dist = deadline - now;
                                            if (dist < 0) { el.innerHTML = "EXPIRED"; return; }
                                            const d = Math.floor(dist / 86400000);
                                            const h = Math.floor((dist % 86400000) / 3600000);
                                            const m = Math.floor((dist % 3600000) / 60000);
                                            const s = Math.floor((dist % 60000) / 1000);
                                            el.innerHTML = "Expires in: " + d + "d " + h + "h " + m + "m " + s + "s";
                                        }
                                        update();
                                        setInterval(update, 1000);
                                    })();
                                </script>
                            <?php endif; ?>
                        </div>
                        
                        <div style="display: flex; align-items: center; gap: 2rem;">
                            <div style="padding: 0.5rem 1.2rem; border-radius: 20px; font-weight: 600; font-size: 0.8rem; text-transform: uppercase; background: <?php echo $order['status'] == 'Delivered' ? '#27ae6022; color: #27ae60' : ($order['status'] == 'Cancelled' ? '#e74c3c22; color: #e74c3c' : 'var(--primary-color)22; color: var(--primary-color)'); ?>;">
                                <?php echo $order['status']; ?>
                            </div>
                            <a href="order-details.php?id=<?php echo $order['id']; ?>" class="btn" style="padding: 0.5rem 1.5rem; border: 1px solid #ddd; font-size: 0.9rem; font-weight: 500;">Details</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 5rem; background: #fff; border-radius: 15px; box-shadow: var(--card-shadow);">
                <i class="fas fa-box-open" style="font-size: 4rem; color: #eee; margin-bottom: 1.5rem; display: block;"></i>
                <p style="color: var(--light-text); font-size: 1.1rem; margin-bottom: 2rem;">You haven't placed any orders yet.</p>
                <a href="products.php" class="btn btn-primary">Start Your First Order</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
