<?php
include 'includes/header.php';

// Check if data is received
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['razorpay_payment_id'])) {
    $payment_id = $_POST['razorpay_payment_id'];
    $order_id = $_POST['order_id']; // This is our internal order ID passed via hidden field or AJAX
    $rzp_order_id = $_POST['razorpay_order_id'];
    $signature = $_POST['razorpay_signature'];

    // In a production environment, you MUST verify the signature here.
    // For this demonstration, we will assume success if payment_id is present.
    // Logic:
    
    // 1. Update Order Status
    $sql = "UPDATE orders SET 
            payment_status = 'Paid', 
            status = 'Shipped', 
            razorpay_payment_id = '$payment_id',
            razorpay_order_id = '$rzp_order_id',
            razorpay_signature = '$signature'
            WHERE id = $order_id";
    
    if ($conn->query($sql)) {
        // 2. Reduce Stock (Now it's officially "Booked")
        $items_res = $conn->query("SELECT product_id, quantity FROM order_items WHERE order_id = $order_id");
        while ($item = $items_res->fetch_assoc()) {
            $pid = $item['product_id'];
            $qty = $item['quantity'];
            $conn->query("UPDATE products SET stock = stock - $qty WHERE id = $pid");
        }

        // 3. Clear Cart
        unset($_SESSION['cart']);

        // 4. Redirect to Success
        header("Location: success.php?order_id=$order_id&payment=success");
        exit;
    } else {
        echo "Error updating order: " . $conn->error;
    }
} else {
    header("Location: index.php");
    exit;
}
?>
