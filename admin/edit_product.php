<?php
require_once 'includes/auth.php';
$pageTitle = "Edit Product";
$active = "products";
$error = "";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    header("Location: products.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $category = trim($_POST['category']);
    $stock = (int)$_POST['stock'];
    $image = $product['image'];

    if (!empty($_FILES['image']['name'])) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image = 'product_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], '../images/' . $image);
    }

    if ($name === '' || $category === '' || $price <= 0) {
        $error = "Please fill all required fields correctly.";
    } else {
        $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, category=?, image=?, stock=? WHERE id=?");
        $stmt->bind_param("ssdssii", $name, $description, $price, $category, $image, $stock, $id);
        $stmt->execute();
        header("Location: products.php");
        exit;
    }
}

include 'includes/layout_top.php';
?>

<h1>Edit Product</h1>

<?php if ($error): ?><div class="alert"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="admin-form">
    <div class="field">
        <label>Product Name</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
    </div>
    <div class="field">
        <label>Description</label>
        <textarea name="description"><?php echo htmlspecialchars($product['description']); ?></textarea>
    </div>
    <div class="field">
        <label>Price (₹)</label>
        <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required>
    </div>
    <div class="field">
        <label>Category</label>
        <input type="text" name="category" value="<?php echo htmlspecialchars($product['category']); ?>" required>
    </div>
    <div class="field">
        <label>Stock Quantity</label>
        <input type="number" name="stock" value="<?php echo $product['stock']; ?>" required>
    </div>
    <div class="field">
        <label>Replace Image (optional)</label>
        <input type="file" name="image" accept="image/*">
    </div>
    <button type="submit" class="btn">Update Product</button>
</form>

<?php include 'includes/layout_bottom.php'; ?>
