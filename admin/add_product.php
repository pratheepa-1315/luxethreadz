<?php
require_once 'includes/auth.php';
$pageTitle = "Add Product";
$active = "products";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $category = trim($_POST['category']);
    $stock = (int)$_POST['stock'];
    $image = 'default.jpg';

    // Optional image upload
    if (!empty($_FILES['image']['name'])) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image = 'product_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], '../images/' . $image);
    }

    if ($name === '' || $category === '' || $price <= 0) {
        $error = "Please fill all required fields correctly.";
    } else {
        $stmt = $conn->prepare("INSERT INTO products (name, description, price, category, image, stock) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdssi", $name, $description, $price, $category, $image, $stock);
        $stmt->execute();
        header("Location: products.php");
        exit;
    }
}

include 'includes/layout_top.php';
?>

<h1>Add Product</h1>

<?php if ($error): ?><div class="alert"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="admin-form">
    <div class="field">
        <label>Product Name</label>
        <input type="text" name="name" required>
    </div>
    <div class="field">
        <label>Description</label>
        <textarea name="description"></textarea>
    </div>
    <div class="field">
        <label>Price (₹)</label>
        <input type="number" step="0.01" name="price" required>
    </div>
    <div class="field">
        <label>Category</label>
        <input type="text" name="category" placeholder="e.g. Men, Women, Kids, Accessories" required>
    </div>
    <div class="field">
        <label>Stock Quantity</label>
        <input type="number" name="stock" value="0" required>
    </div>
    <div class="field">
        <label>Product Image (optional)</label>
        <input type="file" name="image" accept="image/*">
    </div>
    <button type="submit" class="btn">Save Product</button>
</form>

<?php include 'includes/layout_bottom.php'; ?>
