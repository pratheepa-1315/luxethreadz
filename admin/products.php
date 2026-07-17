<?php
require_once 'includes/auth.php';
$pageTitle = "Products";
$active = "products";

$products = $conn->query("SELECT * FROM products ORDER BY created_at DESC");

include 'includes/layout_top.php';
?>

<h1>Products</h1>
<a href="add_product.php" class="btn btn-small" style="margin-bottom:24px;display:inline-block;">+ Add New Product</a>

<table class="data-table">
    <tr><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Actions</th></tr>
    <?php while ($p = $products->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($p['name']); ?></td>
            <td><?php echo htmlspecialchars($p['category']); ?></td>
            <td>₹<?php echo number_format($p['price'], 2); ?></td>
            <td><?php echo $p['stock']; ?></td>
            <td class="actions-cell">
                <a href="edit_product.php?id=<?php echo $p['id']; ?>">Edit</a>
                <form action="delete_product.php" method="POST" style="display:inline;" onsubmit="return confirm('Delete this product?');">
                    <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

<?php include 'includes/layout_bottom.php'; ?>
