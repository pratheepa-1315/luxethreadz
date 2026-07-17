<?php
require_once 'config/db.php';
$pageTitle = "Shop";
$basePath = "";

$category = isset($_GET['category']) ? $_GET['category'] : 'All';

if ($category !== 'All') {
    $stmt = $conn->prepare("SELECT * FROM products WHERE category = ? ORDER BY created_at DESC");
    $stmt->bind_param("s", $category);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
}

$catResult = $conn->query("SELECT DISTINCT category FROM products");
$categories = [];
while ($row = $catResult->fetch_assoc()) {
    $categories[] = $row['category'];
}

include 'includes/header.php';
?>

<style>
.shop-hero {
    position: relative;
    overflow: hidden;
    padding: 56px 28px 40px;
    background:
        radial-gradient(circle at 15% 20%, rgba(193,148,60,0.25) 0%, transparent 45%),
        radial-gradient(circle at 85% 80%, rgba(163,69,47,0.2) 0%, transparent 45%),
        linear-gradient(135deg, #1c1b1a 0%, #3a3530 50%, #1c1b1a 100%);
}
.shop-hero .glow-1 {
    position: absolute;
    top: -60px; left: -60px;
    width: 220px; height: 220px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(193,148,60,0.28), transparent 70%);
    z-index: 0;
}
.shop-hero .glow-2 {
    position: absolute;
    bottom: -80px; right: -40px;
    width: 260px; height: 260px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(163,69,47,0.22), transparent 70%);
    z-index: 0;
}
.shop-hero-inner { position: relative; z-index: 2; max-width: 1180px; margin: 0 auto; text-align: center; }
.shop-hero-inner .eyebrow {
    color: #c1943c;
    letter-spacing: .35em;
    text-transform: uppercase;
    font-size: 12px;
    margin-bottom: 12px;
    font-weight: 600;
}
.shop-hero-inner h2 {
    font-family: 'Playfair Display', serif;
    font-weight: 900;
    font-style: italic;
    font-size: 40px;
    margin-bottom: 28px;
    background: linear-gradient(90deg, #f2ede3 0%, #e8c785 50%, #c1943c 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.filter-tags { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; }
.filter-tags a {
    padding: 10px 22px;
    border-radius: 30px;
    border: 1.5px solid rgba(242,237,227,0.3);
    color: #f2ede3;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: .04em;
    text-transform: uppercase;
    text-decoration: none;
    transition: all .15s ease;
    background: rgba(255,255,255,0.05);
}
.filter-tags a:hover { border-color: #c1943c; background: rgba(193,148,60,0.15); }
.filter-tags a.active {
    background: linear-gradient(90deg, #c1943c, #a97b2b);
    color: #1c1b1a;
    border-color: transparent;
}

.shop-products-area { background: #f9f7f2; padding: 48px 0 60px; }
</style>

<div class="shop-hero">
    <div class="glow-1"></div>
    <div class="glow-2"></div>
    <div class="shop-hero-inner">
        <div class="eyebrow">Luxe Threads Collection</div>
        <h2><?php echo $category === 'All' ? 'All Products' : htmlspecialchars($category); ?></h2>
        <div class="filter-tags">
            <a href="shop.php" class="<?php echo $category === 'All' ? 'active' : ''; ?>">All</a>
            <?php foreach ($categories as $cat): ?>
                <a href="shop.php?category=<?php echo urlencode($cat); ?>" class="<?php echo $category === $cat ? 'active' : ''; ?>"><?php echo htmlspecialchars($cat); ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<div class="shop-products-area">
    <div class="container" id="products">
        <div class="product-grid">
            <?php if ($result->num_rows === 0): ?>
                <p>No products found in this category.</p>
            <?php endif; ?>
            <?php $i = 1; while ($product = $result->fetch_assoc()): ?>
                <a href="product.php?id=<?php echo $product['id']; ?>" class="product-card">
                    <div class="thumb">
                        <span class="look-tag">Look <?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?></span>
                        <?php if (file_exists('images/' . $product['image'])): ?>
                            <img src="images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width:100%;height:100%;object-fit:cover;">
                        <?php else: ?>
                            <div class="placeholder-art"><?php echo htmlspecialchars($product['name']); ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="cat"><?php echo htmlspecialchars($product['category']); ?></div>
                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                    <div class="price">₹<?php echo number_format($product['price'], 2); ?></div>
                </a>
            <?php $i++; endwhile; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>