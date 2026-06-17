<?php
include 'includes/header.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?next=checkout.php");
    exit;
}

// Check if cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: products.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_res = $conn->query("SELECT * FROM users WHERE id = $user_id");
$user = $user_res->fetch_assoc();

$total_price = 0;
foreach ($_SESSION['cart'] as $item) {
    $total_price += $item['price'] * $item['quantity'];
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    $address = sanitize($_POST['address']);
    $payment_method = sanitize($_POST['payment_method']); 
    $transaction_id = isset($_POST['transaction_id']) ? sanitize($_POST['transaction_id']) : '';
    $payment_proof = "";

    // Handle Screenshot Upload for Online Payment
    if ($payment_method == 'ONLINE' && !empty($_FILES['payment_proof']['name'])) {
        $file_name = $_FILES['payment_proof']['name'];
        $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
        $unique_name = "pay_" . time() . "." . $file_ext;
        $target_path = "uploads/" . $unique_name;

        if (move_uploaded_file($_FILES['payment_proof']['tmp_name'], $target_path)) {
            $payment_proof = $unique_name;
        }
    }
    
    // 1. Create Order
    $sql_order = "INSERT INTO orders (user_id, total_price, shipping_address, status, payment_status, transaction_id, payment_proof, payment_method_type) 
                  VALUES ($user_id, $total_price, '$address', 'Pending', 'Unpaid', '$transaction_id', '$payment_proof', '$payment_method')";
    
    if ($conn->query($sql_order)) {
        $order_id = $conn->insert_id;

        // 2. Insert Items
        foreach ($_SESSION['cart'] as $item) {
            $p_id = $item['id'];
            $qty = $item['quantity'];
            $price = $item['price'];
            $size = sanitize($item['size']);
            
            $conn->query("INSERT INTO order_items (order_id, product_id, quantity, price, size) 
                          VALUES ($order_id, $p_id, $qty, $price, '$size')");
        }

        unset($_SESSION['cart']);
        header("Location: success.php?order_id=$order_id&method=$payment_method");
        exit;
    } else {
        $error = "Failed to place order. " . $conn->error;
    }
}

$business_upi = getSetting('business_upi_id');
$shop_name = getSetting('payment_shop_name');
$qr_image = getSetting('payment_qr_code');
?>

<section class="checkout-page" style="padding: 4rem 5%; max-width: 1200px; margin: 0 auto;">
    <h1 style="margin-bottom: 2rem;">Checkout</h1>

    <form action="checkout.php" method="POST" enctype="multipart/form-data" style="display: flex; gap: 3rem; flex-wrap: wrap;">
        <!-- Shipping Info -->
        <div style="flex: 2; min-width: 400px; background: #fff; padding: 2.5rem; border-radius: 15px; box-shadow: var(--card-shadow);">
            <h3 style="margin-bottom: 2rem;">Shipping Information</h3>
            
            <?php if ($error): ?>
                <div style="padding: 1rem; background: #f83c3133; color: #f83c31; border-radius: 5px; margin-bottom: 1.5rem;"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 0.5rem;">Shipping Address</label>
                <textarea name="address" required style="width: 100%; padding: 1rem; border: 1px solid #eee; border-radius: 10px; height: 120px; resize: none; background: #fafafa; font-size: 1rem;"><?php echo htmlspecialchars($user['address']); ?></textarea>
                <p style="font-size: 0.8rem; color: var(--light-text); margin-top: 0.5rem;">Please ensure the address is accurate for timely delivery.</p>
            </div>

            <div class="payment-selection" style="margin-top: 2.5rem; padding-top: 2rem; border-top: 1px solid #eee;">
                <h3 style="margin-bottom: 1.5rem;">Payment Method</h3>
                
                <label style="display: flex; align-items: center; gap: 1rem; padding: 1.5rem; border: 2px solid #eee; border-radius: 10px; cursor: pointer; margin-bottom: 1rem; transition: 0.3s;" class="payment-option">
                    <input type="radio" name="payment_method" value="COD" checked onclick="toggleUPI(false)" style="width: 18px; height: 18px;">
                    <div>
                        <strong style="display: block;">Pay at Shop / COD</strong>
                        <span style="font-size: 0.8rem; color: #777;">Pay when you visit or receive the dress.</span>
                    </div>
                </label>

                <label style="display: flex; align-items: center; gap: 1rem; padding: 1.5rem; border: 2px solid var(--primary-color); border-radius: 10px; cursor: pointer; background: #fbf6ff; transition: 0.3s;" class="payment-option">
                    <input type="radio" name="payment_method" value="ONLINE" onclick="toggleUPI(true)" style="width: 18px; height: 18px;">
                    <div>
                        <strong style="display: block; color: var(--primary-color);">GPay / PhonePe / Paytm / Any UPI App</strong>
                        <span style="font-size: 0.8rem; color: #777;">Secure payment to Admin (<?php echo htmlspecialchars($business_upi ?: 'UPI Not Set'); ?>)</span>
                    </div>
                </label>

                <!-- UPI Details Panel -->
                <div id="upi-details" style="display: none; margin-top: 2rem; padding: 2rem; background: #fff; border-radius: 15px; border: 2px solid var(--primary-color); box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                    <div style="text-align: center; margin-bottom: 2rem;">
                        <span style="display: inline-block; background: #27ae6015; color: #27ae60; padding: 5px 15px; border-radius: 20px; font-size: 0.8rem; font-weight: 700; margin-bottom: 1rem;">SECURE PAYMENT PANEL</span>
                        <h4 style="font-size: 1.1rem; margin-bottom: 1.5rem;">Pay Exactly: <span style="font-size: 1.5rem; color: var(--primary-color);">₹<?php echo number_format($total_price, 2); ?></span></h4>
                        
                        <div style="background: #fff; padding: 1rem; display: inline-block; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                            <?php if($qr_image): ?>
                                <img src="assets/images/<?php echo $qr_image; ?>" style="width: 220px; height: 220px; object-fit: contain;">
                            <?php else: ?>
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?php echo urlencode("upi://pay?pa=$business_upi&pn=".urlencode($shop_name)."&am=$total_price&cu=INR"); ?>" style="width: 200px; height: 200px;">
                            <?php endif; ?>
                        </div>
                        
                        <div style="margin-top: 1.5rem; background: #f9f9f9; padding: 1rem; border-radius: 10px;">
                            <p style="font-size: 0.85rem; color: #666; margin-bottom: 0.3rem;">Send to UPI ID:</p>
                            <h4 style="font-size: 1.25rem; font-weight: 800; color: #333; letter-spacing: 0.5px;"><?php echo htmlspecialchars($business_upi ?: 'Please Contact Shop owner for UPI'); ?></h4>
                        </div>
                    </div>

                    <div style="background: #fff; padding: 1.5rem; border-radius: 10px; border: 1px solid #eee;">
                        <p style="font-size: 0.85rem; font-weight: 700; margin-bottom: 1rem; color: #e74c3c;">UPLOAD PROOF AFTER PAYMENT:</p>
                        
                        <div class="form-group" style="margin-bottom: 1rem;">
                            <label style="font-size: 0.8rem; font-weight: 600;">Transaction ID / UTR</label>
                            <input type="text" name="transaction_id" id="trans_id" placeholder="Enter last 4-12 digits" style="width: 100%; padding: 0.7rem; border: 1px solid #ddd; border-radius: 8px;">
                        </div>

                        <div class="form-group">
                            <label style="font-size: 0.8rem; font-weight: 600;">Payment Screenshot</label>
                            <input type="file" name="payment_proof" id="pay_proof" accept="image/*" style="width: 100%; font-size: 0.8rem;">
                        </div>
                    </div>
                </div>
            </div>
            
            <p style="margin-top: 2rem; font-size: 0.85rem; color: #555; line-height: 1.5; background: #fff8e1; padding: 1rem; border-radius: 8px; border-left: 4px solid #ffc107;">
                <i class="fas fa-info-circle"></i> <strong>Booking Policy:</strong> Dresses are confirmed only after we verify your payment. Unverified orders will be cancelled automatically within 2 hours.
            </p>
        </div>
        
<script>
function toggleUPI(show) {
    document.getElementById('upi-details').style.display = show ? 'block' : 'none';
    document.getElementById('trans_id').required = show;
    document.getElementById('pay_proof').required = show;
}
</script>

        <!-- Summary -->
        <div style="flex: 1; min-width: 300px; background: #fff; padding: 2rem; border-radius: 15px; box-shadow: var(--card-shadow); height: fit-content;">
            <h3 style="margin-bottom: 1.5rem; border-bottom: 1px solid #eee; padding-bottom: 1rem;">Final Summary</h3>
            
            <div style="max-height: 250px; overflow-y: auto; margin-bottom: 1.5rem; padding-right: 0.5rem;">
                <?php foreach ($_SESSION['cart'] as $item): ?>
                    <div style="display: flex; gap: 1rem; margin-bottom: 1rem; font-size: 0.9rem;">
                        <img src="<?php echo $item['image'] ? 'uploads/'.$item['image'] : 'https://placehold.co/50x60?text=Dress'; ?>" style="width: 50px; height: 65px; object-fit: cover; border-radius: 5px;">
                        <div style="flex: 1;">
                            <p style="font-weight: 600;"><?php echo htmlspecialchars($item['name']); ?></p>
                            <p style="color: var(--light-text);">Qty: <?php echo $item['quantity']; ?> | Size: <?php echo $item['size']; ?></p>
                            <p style="font-weight: 500; margin-top: 0.2rem;">₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div style="border-top: 1px dashed #eee; padding-top: 1.5rem; margin-top: 1rem;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.8rem;">
                    <span>Subtotal</span>
                    <span>₹<?php echo number_format($total_price, 2); ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 1.5rem;">
                    <span>Shipping</span>
                    <span style="color: #27ae60;">FREE</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-weight: 700; font-size: 1.4rem; padding-top: 1rem; border-top: 2px solid #333;">
                    <span>Total</span>
                    <span>₹<?php echo number_format($total_price, 2); ?></span>
                </div>
            </div>

            <button type="submit" name="place_order" class="btn btn-primary" style="width: 100%; height: 55px; margin-top: 2rem; font-size: 1.1rem;">Place Order Now</button>
            <p style="text-align: center; margin-top: 1rem; font-size: 0.8rem; color: #999;">By placing your order, you agree to our Terms of Service.</p>
        </div>
    </form>
</section>

<?php include 'includes/footer.php'; ?>
