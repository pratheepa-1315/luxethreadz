<?php
require_once 'includes/auth.php';
$pageTitle = "Dashboard";
$active = "dashboard";

$productCount = $conn->query("SELECT COUNT(*) as c FROM products")->fetch_assoc()['c'];
$orderCount = $conn->query("SELECT COUNT(*) as c FROM orders")->fetch_assoc()['c'];
$revenue = $conn->query("SELECT COALESCE(SUM(total),0) as r FROM orders")->fetch_assoc()['r'];

$recentOrders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5");

include 'includes/layout_top.php';
?>

<h1>Dashboard</h1>

<div class="stat-cards">
    <div class="stat-card">
        <div class="num"><?php echo $productCount; ?></div>
        <div class="label">Total Products</div>
    </div>
    <div class="stat-card">
        <div class="num"><?php echo $orderCount; ?></div>
        <div class="label">Total Orders</div>
    </div>
    <div class="stat-card">
        <div class="num">₹<?php echo number_format($revenue, 2); ?></div>
        <div class="label">Total Revenue</div>
    </div>
</div>

<h2 style="font-size:22px;margin-bottom:16px;">Recent Orders</h2>
<table class="data-table">
    <tr><th>Order ID</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th></tr>
    <?php while ($o = $recentOrders->fetch_assoc()): ?>
        <tr>
            <td>#LT<?php echo str_pad($o['id'], 5, '0', STR_PAD_LEFT); ?></td>
            <td><?php echo htmlspecialchars($o['full_name']); ?></td>
            <td>₹<?php echo number_format($o['total'], 2); ?></td>
            <td><span class="status-pill"><?php echo htmlspecialchars($o['status']); ?></span></td>
            <td><?php echo date('d M Y', strtotime($o['created_at'])); ?></td>
        </tr>
    <?php endwhile; ?>
</table>

<?php include 'includes/layout_bottom.php'; ?>
