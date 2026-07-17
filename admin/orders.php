<?php
require_once 'includes/auth.php';
$pageTitle = "Orders";
$active = "orders";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $orderId = (int)$_POST['order_id'];
    $status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $orderId);
    $stmt->execute();
    header("Location: orders.php");
    exit;
}

$orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");

include 'includes/layout_top.php';
?>

<h1>Orders</h1>

<table class="data-table">
    <tr><th>Order ID</th><th>Customer</th><th>Phone</th><th>Total</th><th>Status</th><th>Date</th><th>Update</th></tr>
    <?php while ($o = $orders->fetch_assoc()): ?>
        <tr>
            <td>#LT<?php echo str_pad($o['id'], 5, '0', STR_PAD_LEFT); ?></td>
            <td><?php echo htmlspecialchars($o['full_name']); ?></td>
            <td><?php echo htmlspecialchars($o['phone']); ?></td>
            <td>₹<?php echo number_format($o['total'], 2); ?></td>
            <td><span class="status-pill"><?php echo htmlspecialchars($o['status']); ?></span></td>
            <td><?php echo date('d M Y', strtotime($o['created_at'])); ?></td>
            <td>
                <form method="POST" style="display:flex;gap:8px;">
                    <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
                    <select name="status" style="padding:6px;border:1px solid var(--line);">
                        <?php foreach (['pending','confirmed','shipped','delivered'] as $s): ?>
                            <option value="<?php echo $s; ?>" <?php echo $o['status'] === $s ? 'selected' : ''; ?>><?php echo ucfirst($s); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-small">Save</button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

<?php include 'includes/layout_bottom.php'; ?>
