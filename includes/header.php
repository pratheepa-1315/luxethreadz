<?php
$cartCount = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartCount += $item['qty'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($pageTitle) ? $pageTitle . ' | Luxe Threads' : 'Luxe Threads'; ?></title>
<link rel="icon" type="image/x-icon" href="<?php echo isset($basePath) ? $basePath : ''; ?>images/favicon.ico">
<link rel="stylesheet" href="<?php echo isset($basePath) ? $basePath : ''; ?>css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container">
        <a href="<?php echo isset($basePath) ? $basePath : ''; ?>index.php" class="brand">Luxe<span>Threads</span></a>
        <button class="nav-toggle" id="navToggle" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
        <ul class="nav-links" id="navLinks">
            <li><a href="<?php echo isset($basePath) ? $basePath : ''; ?>index.php">Home</a></li>
            <li><a href="<?php echo isset($basePath) ? $basePath : ''; ?>shop.php">Shop</a></li>
            <li><a href="<?php echo isset($basePath) ? $basePath : ''; ?>cart.php">Cart<span class="cart-badge"><?php echo $cartCount; ?></span></a></li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="<?php echo isset($basePath) ? $basePath : ''; ?>logout.php">Logout (<?php echo htmlspecialchars($_SESSION['user_name']); ?>)</a></li>
            <?php else: ?>
                <li><a href="<?php echo isset($basePath) ? $basePath : ''; ?>login.php">Login</a></li>
            <?php endif; ?>
        </ul>
    </div>
</header>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var toggle = document.getElementById('navToggle');
    var links = document.getElementById('navLinks');
    if (toggle && links) {
        toggle.addEventListener('click', function () {
            links.classList.toggle('open');
            toggle.classList.toggle('open');
        });
    }
});
</script>
