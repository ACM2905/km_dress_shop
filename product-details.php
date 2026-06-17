<?php
include 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product_res = $conn->query("SELECT * FROM products WHERE id = $id");

if ($product_res->num_rows == 0) {
    echo "<section style='padding: 5rem 5%; text-align: center;'><h2>Product not found!</h2><a href='products.php' class='btn btn-primary'>Back to Shop</a></section>";
    include 'includes/footer.php';
    exit;
}

$product = $product_res->fetch_assoc();

// Fetch Images
$images_res = $conn->query("SELECT * FROM product_images WHERE product_id = $id");
$images = [];
while ($img = $images_res->fetch_assoc()) {
    $images[] = $img['image_path'];
}

// Fetch Reviews
$reviews_res = $conn->query("
    SELECT r.*, u.name 
    FROM reviews r 
    JOIN users u ON r.user_id = u.id 
    WHERE r.product_id = $id 
    ORDER BY r.created_at DESC
");
?>

<section class="product-details" style="padding: 4rem 5%; max-width: 1400px; margin: 0 auto; display: flex; flex-wrap: wrap; gap: 4rem;">
    <!-- Gallery -->
    <div class="gallery" style="flex: 1; display: flex; flex-direction: column; gap: 1rem; min-width: 350px;">
        <div class="zoom-container" style="height: 600px; overflow: hidden; border-radius: 15px; box-shadow: var(--card-shadow); cursor: zoom-in;">
            <img id="main-image" src="<?php echo !empty($images) ? 'uploads/'.$images[0] : 'https://placehold.co/600x800?text=No+Image'; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;">
        </div>
        <div class="thumbnails" style="display: flex; gap: 1rem; overflow-x: auto; padding-bottom: 0.5rem;">
            <?php foreach ($images as $img): ?>
                <img src="uploads/<?php echo $img; ?>" class="thumbnail" data-src="uploads/<?php echo $img; ?>" style="width: 80px; height: 100px; object-fit: cover; border-radius: 5px; cursor: pointer; border: 2px solid transparent;">
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Info -->
    <div class="product-info-detailed" style="flex: 1; min-width: 350px;">
        <p style="color: var(--primary-color); font-weight: 600; margin-bottom: 0.5rem;"><?php echo $product['category']; ?></p>
        <h1 style="font-size: 2.5rem; line-height: 1.2; margin-bottom: 1rem;"><?php echo htmlspecialchars($product['name']); ?></h1>
        
        <div class="rating" style="margin-bottom: 1rem; font-size: 1.2rem;">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
            <span style="color: var(--light-text); font-size: 1rem;">(<?php echo $product['review_count']; ?> reviews)</span>
        </div>

        <h2 style="color: var(--primary-color); font-size: 2rem; margin-bottom: 1.5rem;">₹<?php echo number_format($product['price'], 2); ?></h2>

        <p style="margin-bottom: 2rem; color: var(--light-text); border-bottom: 1px solid #eee; padding-bottom: 2rem;">
            <?php echo nl2br(htmlspecialchars($product['description'])); ?>
        </p>

        <!-- Selection Form -->
        <form action="cart.php" method="POST">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

            <div class="selection-group" style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Select Size</label>
                <div style="display: flex; gap: 1rem;">
                    <?php 
                    $sizes = explode(',', $product['sizes']);
                    $firstSize = true;
                    foreach ($sizes as $s): 
                        $s = trim($s);
                        if(empty($s)) continue;
                    ?>
                        <label style="cursor: pointer;">
                            <input type="radio" name="size" value="<?php echo $s; ?>" <?php echo $firstSize ? 'checked' : ''; ?> required style="display: none;">
                            <span class="size-pill" style="display: inline-block; padding: 0.6rem 1.8rem; border: 2px solid #ddd; border-radius: 8px; text-transform: uppercase; font-weight: 700; transition: all 0.3s; color: #555;"><?php echo $s; ?></span>
                        </label>
                    <?php 
                    $firstSize = false;
                    endforeach; ?>
                </div>
            </div>

<style>
.size-pill:hover { border-color: var(--primary-color); color: var(--primary-color); }
input[type="radio"]:checked + .size-pill { background: var(--primary-color); border-color: var(--primary-color); color: #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
</style>

            <div class="selection-group" style="margin-bottom: 2rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Quantity</label>
                <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" style="width: 100px; padding: 0.6rem; border: 1px solid #ddd; border-radius: 5px;">
                <span style="margin-left: 1rem; color: <?php echo $product['stock'] > 0 ? '#27ae60' : '#e74c3c'; ?>; font-weight: 600;">
                    <?php echo $product['stock'] > 0 ? 'In Stock ('.$product['stock'].' left)' : 'Out of Stock'; ?>
                </span>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; height: 55px; font-size: 1.1rem;" <?php echo $product['stock'] <= 0 ? 'disabled' : ''; ?>>
                Add to Cart <i class="fas fa-shopping-bag" style="margin-left: 0.5rem;"></i>
            </button>
        </form>

        <!-- Product Specs -->
        <div class="specs" style="margin-top: 3rem; background: #fff; padding: 1.5rem; border-radius: 10px;">
            <p style="margin-bottom: 0.5rem;"><strong>Fabric:</strong> <?php echo htmlspecialchars($product['fabric']); ?></p>
            <p style="margin-bottom: 0.5rem;"><strong>Color:</strong> <?php echo htmlspecialchars($product['color']); ?></p>
            <p style="margin-bottom: 0.5rem;"><strong>Suitable for:</strong> <?php echo htmlspecialchars($product['category']); ?></p>
        </div>
    </div>
</section>

<!-- Review Section -->
<section style="padding: 4rem 5%; max-width: 1400px; margin: 0 auto;">
    <h2 style="margin-bottom: 2rem; border-bottom: 2px solid var(--primary-color); display: inline-block; padding-bottom: 0.5rem;">Customer Reviews</h2>
    <div class="reviews-list">
        <?php if ($reviews_res->num_rows > 0): ?>
            <?php while ($review = $reviews_res->fetch_assoc()): ?>
                <div class="review-card" style="background: #fff; padding: 1.5rem; border-radius: 10px; box-shadow: var(--card-shadow); margin-bottom: 1.5rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                        <strong><?php echo htmlspecialchars($review['name']); ?></strong>
                        <span style="color: #f1c40f;">
                            <?php for($i=0; $i<$review['rating']; $i++) echo "<i class='fas fa-star'></i>"; ?>
                        </span>
                    </div>
                    <p style="color: #555;"><?php echo nl2br(htmlspecialchars($review['comment'])); ?></p>
                    <small style="color: #999; margin-top: 1rem; display: block;"><?php echo date('M d, Y', strtotime($review['created_at'])); ?></small>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No reviews yet. Be the first to review this product!</p>
        <?php endif; ?>
    </div>
</section>

<style>
/* CSS for active thumbnail and radio selection */
.thumbnail.active { border-color: var(--primary-color); opacity: 0.7; }
input[type="radio"]:checked + span { background: var(--primary-color); color: #fff; border-color: var(--primary-color); }
</style>

<?php include 'includes/footer.php'; ?>
