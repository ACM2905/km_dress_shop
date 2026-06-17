<?php
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = $_SESSION['user_id'];

// Check if product exists
$p_res = $conn->query("SELECT name FROM products WHERE id = $product_id");
if ($p_res->num_rows == 0) {
    echo "<p>Product not found.</p>"; exit;
}
$product_name = $p_res->fetch_assoc()['name'];

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_review'])) {
    $rating = (int)$_POST['rating'];
    $comment = sanitize($_POST['comment']);

    $sql = "INSERT INTO reviews (user_id, product_id, rating, comment) VALUES ($user_id, $product_id, $rating, '$comment')";
    
    if ($conn->query($sql)) {
        // Update product average rating and count
        $conn->query("UPDATE products p SET 
            review_count = (SELECT COUNT(*) FROM reviews WHERE product_id = p.id),
            rating = (SELECT AVG(rating) FROM reviews WHERE product_id = p.id) 
            WHERE id = $product_id");
        
        $success = "Thank you for your review!";
    } else {
        $error = "Failed to submit review: " . $conn->error;
    }
}
?>

<section style="padding: 5rem 5%; max-width: 600px; margin: 0 auto; min-height: 80vh;">
    <div style="background: #fff; padding: 3rem; border-radius: 15px; box-shadow: var(--card-shadow);">
        <h1 style="margin-bottom: 1rem;">Rate & Review</h1>
        <p style="color: var(--light-text); margin-bottom: 2rem;">Share your experience with <strong><?php echo htmlspecialchars($product_name); ?></strong></p>

        <?php if ($success): ?>
            <div style="padding: 1rem; background: #2ecc7122; color: #2ecc71; border-radius: 5px; margin-bottom: 2rem;"><?php echo $success; ?></div>
            <a href="product-details.php?id=<?php echo $product_id; ?>" class="btn btn-primary" style="display: block; width: 100%; text-align: center;">View Product Review</a>
        <?php else: ?>
            <?php if ($error): ?>
                <div style="padding: 1rem; background: #e74c3c22; color: #e74c3c; border-radius: 5px; margin-bottom: 2rem;"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="review-product.php?id=<?php echo $product_id; ?>" method="POST">
                <div class="form-group" style="margin-bottom: 2rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 1rem;">Select Star Rating</label>
                    <div class="star-rating" style="display: flex; gap: 1rem;">
                        <?php for($i=5; $i>=1; $i--): ?>
                            <input type="radio" name="rating" value="<?php echo $i; ?>" id="star<?php echo $i; ?>" required style="display: none;">
                            <label for="star<?php echo $i; ?>" style="cursor: pointer; font-size: 2rem; color: #ddd;"><i class="fas fa-star"></i></label>
                        <?php endfor; ?>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 2rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Your Review Comment</label>
                    <textarea name="comment" required style="width: 100%; padding: 1rem; border: 1px solid #ddd; border-radius: 10px; height: 120px; resize: none;"></textarea>
                </div>

                <button type="submit" name="submit_review" class="btn btn-primary" style="width: 100%; height: 50px;">Submit Review</button>
            </form>
        <?php endif; ?>
    </div>
</section>

<style>
/* CSS for active star rating selection */
.star-rating input:checked + label,
.star-rating input:checked ~ label { color: #f1c40f !important; }
.star-rating { flex-direction: row-reverse; justify-content: flex-end; }
</style>

<?php include 'includes/footer.php'; ?>
