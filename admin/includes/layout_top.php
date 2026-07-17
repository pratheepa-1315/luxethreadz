<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($pageTitle) ? $pageTitle . ' | Admin' : 'Admin'; ?></title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="admin-shell">
    <aside class="admin-sidebar">
        <h2>Luxe<span>Admin</span></h2>
        <nav>
            <a href="dashboard.php" class="<?php echo ($active ?? '') === 'dashboard' ? 'active' : ''; ?>">Dashboard</a>
            <a href="products.php" class="<?php echo ($active ?? '') === 'products' ? 'active' : ''; ?>">Products</a>
            <a href="orders.php" class="<?php echo ($active ?? '') === 'orders' ? 'active' : ''; ?>">Orders</a>
            <a href="../logout.php">Logout</a>
            <a href="../index.php">View Store &rarr;</a>
        </nav>
    </aside>
    <main class="admin-main">
