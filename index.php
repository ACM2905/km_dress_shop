<?php
include 'includes/header.php';

// Fetch Featured Products (last 8)
$featured_products = $conn->query("
    SELECT p.*, (SELECT image_path FROM product_images WHERE product_id = p.id LIMIT 1) AS image 
    FROM products p 
    ORDER BY created_at DESC 
    LIMIT 8
");
?>

<?php 
$hero_img = getSetting('homepage_hero_image');
$bg_style = $hero_img ? "background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('assets/images/$hero_img');" : "";
?>
<section class="hero" style="<?php echo $bg_style; ?>">
    <h1><?php echo getSetting('homepage_title'); ?></h1>
    <p><?php echo getSetting('homepage_subtitle'); ?></p>
    <a href="products.php" class="btn btn-primary">Shop Now</a>
</section>

<section class="categories">
    <div class="category-grid">
        <?php 
        $cats = getCategories();
        while($cat = $cats->fetch_assoc()): 
            $img = !empty($cat['image_path']) ? 'uploads/'.$cat['image_path'] : 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1350&q=80';
        ?>
            <a href="products.php?category=<?php echo urlencode($cat['name']); ?>" class="category-card" style="background-image: url('<?php echo $img; ?>');">
                <div class="category-content">
                    <h2><?php echo htmlspecialchars($cat['name']); ?></h2>
                    <p><?php echo htmlspecialchars($cat['description'] ?: 'Latest Collection'); ?></p>
                </div>
            </a>
        <?php endwhile; ?>
    </div>
</section>

<section class="products-section">
    <h2 style="text-align: center; margin-bottom: 2rem;">Featured Collections</h2>
    <div class="products-grid">
        <?php if ($featured_products->num_rows > 0): ?>
            <?php while ($product = $featured_products->fetch_assoc()): ?>
                <div class="product-card">
                    <a href="product-details.php?id=<?php echo $product['id']; ?>">
                        <div class="product-image">
                            <img src="<?php echo $product['image'] ? 'uploads/'.$product['image'] : 'https://placehold.co/400x500?text=No+Image'; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        </div>
                        <div class="product-info">
                            <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                                <span style="color: var(--light-text); font-size: 0.8rem;">(<?php echo $product['review_count']; ?>)</span>
                            </div>
                            <p class="product-price">₹<?php echo number_format($product['price'], 2); ?></p>
                        </div>
                    </a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="grid-column: 1/-1; text-align: center;">No products available at the moment. Check back soon!</p>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
