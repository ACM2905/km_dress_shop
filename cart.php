<?php
include 'includes/header.php';

// Action Logic
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    
    if ($action == 'add') {
        $size = isset($_POST['size']) ? sanitize($_POST['size']) : 'M';
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

        // Fetch product info to store in session (to minimize queries on cart page)
        $p_res = $conn->query("SELECT name, price, (SELECT image_path FROM product_images WHERE product_id = $product_id LIMIT 1) as image FROM products WHERE id = $product_id");
        $p = $p_res->fetch_assoc();

        $cart_id = $product_id . "_" . $size; // Unique ID for product + size combo

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$cart_id])) {
            $_SESSION['cart'][$cart_id]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$cart_id] = [
                'id' => $product_id,
                'name' => $p['name'],
                'price' => $p['price'],
                'size' => $size,
                'quantity' => $quantity,
                'image' => $p['image']
            ];
        }
    } elseif ($action == 'update') {
        $cart_id = $_POST['cart_id'];
        $quantity = (int)$_POST['quantity'];
        if ($quantity > 0) {
            $_SESSION['cart'][$cart_id]['quantity'] = $quantity;
        } else {
            unset($_SESSION['cart'][$cart_id]);
        }
    } elseif ($action == 'remove') {
        $cart_id = $_POST['cart_id'];
        unset($_SESSION['cart'][$cart_id]);
    }
    
    header("Location: cart.php");
    exit;
}

$total_price = 0;
?>

<section class="cart-page" style="padding: 4rem 5%; max-width: 1200px; margin: 0 auto;">
    <h1 style="margin-bottom: 2rem;">Your Shopping Bag</h1>

    <div style="display: flex; gap: 3rem; flex-wrap: wrap;">
        <!-- Items List -->
        <div style="flex: 2; min-width: 400px;">
            <?php if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
                <?php foreach ($_SESSION['cart'] as $cart_id => $item): 
                    $subtotal = $item['price'] * $item['quantity'];
                    $total_price += $subtotal;
                ?>
                    <div class="cart-item" style="display: flex; gap: 2rem; background: #fff; padding: 1.5rem; border-radius: 10px; box-shadow: var(--card-shadow); margin-bottom: 1.5rem;">
                        <img src="<?php echo $item['image'] ? 'uploads/'.$item['image'] : 'https://placehold.co/100x120?text=Dress'; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" style="width: 100px; height: 130px; border-radius: 5px; object-fit: cover;">
                        
                        <div style="flex: 1;">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                                <h3 style="margin-bottom: 0.5rem; font-size: 1.1rem;"><?php echo htmlspecialchars($item['name']); ?></h3>
                                <form action="cart.php" method="POST">
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="cart_id" value="<?php echo $cart_id; ?>">
                                    <button type="submit" style="background: none; border: none; color: #e74c3c; cursor: pointer; font-size: 1rem;"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                            <p style="color: var(--light-text); font-size: 0.9rem; margin-bottom: 0.5rem;">Size: <?php echo $item['size']; ?></p>
                            <p style="font-weight: 600; color: var(--primary-color); margin-bottom: 1rem;">₹<?php echo number_format($item['price'], 2); ?></p>
                            
                            <form action="cart.php" method="POST" style="display: flex; align-items: center; gap: 1rem;">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="cart_id" value="<?php echo $cart_id; ?>">
                                <label style="font-size: 0.8rem; font-weight: 600;">Qty:</label>
                                <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" max="99" style="width: 60px; padding: 0.3rem; border: 1px solid #ddd; border-radius: 5px;" onchange="this.form.submit()">
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 4rem; background: #fff; border-radius: 10px;">
                    <i class="fas fa-shopping-bag" style="font-size: 4rem; color: #eee; margin-bottom: 1.5rem;"></i>
                    <p style="font-size: 1.2rem; color: #777;">Your cart is empty.</p>
                    <a href="products.php" class="btn btn-primary" style="display: inline-block; margin-top: 1.5rem;">Start Shopping</a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Order Summary -->
        <?php if (!empty($_SESSION['cart'])): ?>
            <div style="flex: 1; min-width: 300px; height: fit-content; background: #fff; padding: 2rem; border-radius: 10px; box-shadow: var(--card-shadow);">
                <h3 style="margin-bottom: 1.5rem; border-bottom: 1px solid #eee; padding-bottom: 1rem;">Order Summary</h3>
                <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                    <span>Price (<?php echo count($_SESSION['cart']); ?> items)</span>
                    <span>₹<?php echo number_format($total_price, 2); ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                    <span>Delivery Charges</span>
                    <span style="color: #27ae60;">FREE</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 1.5rem; padding-top: 1.5rem; border-top: 2px dashed #eee; font-weight: 700; font-size: 1.3rem;">
                    <span>Total Price</span>
                    <span>₹<?php echo number_format($total_price, 2); ?></span>
                </div>
                <a href="checkout.php" class="btn btn-primary" style="display: block; width: 100%; text-align: center; height: 50px; line-height: 25px;">Proceed to Checkout</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
