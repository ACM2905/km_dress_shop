<?php
include 'includes/header.php';

// Filter Logic
$category = isset($_GET['category']) ? sanitize($_GET['category']) : '';
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$min_price = isset($_GET['min_price']) ? (float)$_GET['min_price'] : 0;
$max_price = isset($_GET['max_price']) ? (float)$_GET['max_price'] : 100000;
$size = isset($_GET['size']) ? sanitize($_GET['size']) : '';
$color = isset($_GET['color']) ? sanitize($_GET['color']) : '';
$fabric = isset($_GET['fabric']) ? sanitize($_GET['fabric']) : '';

// Build Query
$sql = "SELECT p.*, (SELECT image_path FROM product_images WHERE product_id = p.id LIMIT 1) AS image FROM products p WHERE 1=1";

if ($category) $sql .= " AND category = '$category'";
if ($search) $sql .= " AND (name LIKE '%$search%' OR description LIKE '%$search%')";
if ($min_price) $sql .= " AND price >= $min_price";
if ($max_price) $sql .= " AND price <= $max_price";
if ($size) $sql .= " AND sizes LIKE '%$size%'";
if ($color) $sql .= " AND color = '$color'";
if ($fabric) $sql .= " AND fabric = '$fabric'";

$sql .= " ORDER BY created_at DESC";
$products_res = $conn->query($sql);
?>

<div class="products-page" style="display: flex; gap: 2rem; padding: 2rem 5%; max-width: 1400px; margin: 0 auto;">
    <!-- Filters Sidebar -->
    <aside class="filters" style="flex: 1; position: sticky; top: 100px; height: fit-content; background: #fff; padding: 1.5rem; border-radius: 10px; box-shadow: var(--card-shadow);">
        <h3>Filters</h3>
        <form action="products.php" method="GET">
            <input type="hidden" name="search" value="<?php echo $search; ?>">

            <div class="filter-group" style="margin-top: 1rem;">
                <label>Category</label>
                <select name="category" onchange="this.form.submit()" style="width: 100%; padding: 0.5rem; border-radius: 5px; border: 1px solid #ddd;">
                    <option value="">All Categories</option>
                    <option value="Men" <?php echo $category == 'Men' ? 'selected' : ''; ?>>Men</option>
                    <option value="Women" <?php echo $category == 'Women' ? 'selected' : ''; ?>>Women</option>
                    <option value="Kids" <?php echo $category == 'Kids' ? 'selected' : ''; ?>>Kids</option>
                </select>
            </div>

            <div class="filter-group" style="margin-top: 1rem;">
                <label>Price Range (₹)</label>
                <div style="display: flex; gap: 0.5rem;">
                    <input type="number" name="min_price" placeholder="Min" value="<?php echo $min_price > 0 ? $min_price : ''; ?>" style="width: 50%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 5px;">
                    <input type="number" name="max_price" placeholder="Max" value="<?php echo $max_price < 100000 ? $max_price : ''; ?>" style="width: 50%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 5px;">
                </div>
            </div>

            <div class="filter-group" style="margin-top: 1rem;">
                <label>Size</label>
                <select name="size" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="">Any Size</option>
                    <option value="S" <?php echo $size == 'S' ? 'selected' : ''; ?>>S</option>
                    <option value="M" <?php echo $size == 'M' ? 'selected' : ''; ?>>M</option>
                    <option value="L" <?php echo $size == 'L' ? 'selected' : ''; ?>>L</option>
                    <option value="XL" <?php echo $size == 'XL' ? 'selected' : ''; ?>>XL</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1.5rem; padding: 0.6rem;">Apply Filter</button>
            <a href="products.php" style="display: block; text-align: center; margin-top: 1rem; color: var(--light-text); font-size: 0.9rem;">Clear All</a>
        </form>
    </aside>

    <!-- Products List -->
    <section style="flex: 4;">
        <h2 style="margin-bottom: 2rem;">Shop Our Collection</h2>
        <div class="products-grid">
            <?php if ($products_res->num_rows > 0): ?>
                <?php while ($product = $products_res->fetch_assoc()): ?>
                    <div class="product-card">
                        <a href="product-details.php?id=<?php echo $product['id']; ?>">
                            <div class="product-image">
                                <img src="<?php echo $product['image'] ? 'uploads/'.$product['image'] : 'https://placehold.co/400x500?text=No+Image'; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            </div>
                            <div class="product-info">
                                <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                                <p class="product-price">₹<?php echo number_format($product['price'], 2); ?></p>
                                <p style="color: var(--light-text); font-size: 0.8rem; margin-top: 0.5rem;">
                                    <?php echo htmlspecialchars($product['fabric']); ?> | <?php echo htmlspecialchars($product['color']); ?>
                                </p>
                            </div>
                        </a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 3rem; background: #fff; border-radius: 10px;">
                    <i class="fas fa-search" style="font-size: 3rem; color: #ddd; margin-bottom: 1rem;"></i>
                    <p>No products found matching your criteria.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>
