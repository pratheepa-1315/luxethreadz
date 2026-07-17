<?php
require_once 'config/db.php';
$basePath = "";

// Remove item
if (isset($_GET['remove'])) {
    unset($_SESSION['cart'][$_GET['remove']]);
    header("Location: cart.php");
    exit;
}

// Update quantities
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    foreach ($_POST['qty'] as $id => $qty) {
        $qty = max(1, (int)$qty);
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty'] = $qty;
        }
    }
    header("Location: cart.php");
    exit;
}

$pageTitle = "Your Bag";
$cart = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['qty'];
}

include 'includes/header.php';
?>

<style>
.bag-hero {
    position: relative;
    overflow: hidden;
    padding: 50px 28px 36px;
    text-align: center; 
    background:
        radial-gradient(circle at 15% 20%, rgba(193,148,60,0.25) 0%, transparent 45%),
        radial-gradient(circle at 85% 80%, rgba(163,69,47,0.2) 0%, transparent 45%),
        linear-gradient(135deg, #1c1b1a 0%, #3a3530 50%, #1c1b1a 100%);
}
.bag-hero .eyebrow {
    color: #c1943c;
    letter-spacing: .35em;
    text-transform: uppercase;
    font-size: 12px;
    margin-bottom: 10px;
    font-weight: 600;
    position: relative;
    z-index: 2;
}
.bag-hero h2 {
    font-family: 'Playfair Display', serif;
    font-weight: 900;
    font-style: italic;
    font-size: 38px;
    margin: 0;
    position: relative;
    z-index: 2;
    background: linear-gradient(90deg, #f2ede3 0%, #e8c785 50%, #c1943c 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.bag-body { background: #f9f7f2; padding: 48px 0 70px; }

.empty-state {
    text-align: center;
    background: #fff;
    max-width: 480px;
    margin: 20px auto 0;
    padding: 50px 36px;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.06);
}
.empty-state h2 { font-family:'Playfair Display', serif; font-size: 26px; color:#1c1b1a; margin-bottom: 10px; }
.empty-state p { color: #8a8378; margin-bottom: 4px; }
.empty-state .btn {
    display: inline-block;
    background: linear-gradient(90deg, #c1943c, #a97b2b);
    color: #1c1b1a;
    padding: 14px 34px;
    border-radius: 30px;
    font-weight: 800;
    font-size: 13px;
    letter-spacing: .06em;
    text-transform: uppercase;
    text-decoration: none;
    box-shadow: 0 8px 22px rgba(193,148,60,0.35);
    transition: transform .15s ease;
}
.empty-state .btn:hover { transform: translateY(-2px); }

.cart-table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
}
.cart-table th {
    text-align: left;
    background: #1c1b1a;
    color: #e8c785;
    font-size: 12px;
    letter-spacing: .08em;
    text-transform: uppercase;
    padding: 16px 18px;
    font-weight: 700;
}
.cart-table td {
    padding: 18px;
    border-bottom: 1px solid #eee6d8;
    font-size: 14px;
    color: #333;
}
.cart-table tr:last-child td { border-bottom: none; }

.cart-item-info { display: flex; align-items: center; gap: 14px; }
.mini-thumb {
    width: 56px; height: 56px;
    border-radius: 12px;
    overflow: hidden;
    background: #f2ede3;
    display: flex; align-items: center; justify-content: center;
    font-size: 10px; color: #8a8378; text-align: center; flex-shrink: 0;
}
.qty-input {
    width: 60px;
    padding: 8px 10px;
    border: 1.5px solid #ddd5c5;
    border-radius: 10px;
    font-size: 14px;
    text-align: center;
}
.remove-link { color: #a3452f; font-size: 12px; font-weight: 700; text-decoration: none; text-transform: uppercase; letter-spacing: .04em; }
.remove-link:hover { text-decoration: underline; }

.btn-outline.btn-small {
    display: inline-block;
    margin-top: 18px;
    background: transparent;
    border: 1.5px solid #1c1b1a;
    color: #1c1b1a;
    padding: 12px 26px;
    border-radius: 30px;
    font-weight: 700;
    font-size: 13px;
    letter-spacing: .04em;
    text-transform: uppercase;
    cursor: pointer;
    transition: all .15s ease;
}
.btn-outline.btn-small:hover { background: #1c1b1a; color: #f2ede3; }

.cart-summary {
    max-width: 380px;
    margin: 36px 0 0 auto;
    background: #fff;
    border-radius: 18px;
    padding: 28px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.06);
}
.cart-summary .row {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    font-size: 14px;
    color: #6b6560;
}
.cart-summary .row.total {
    border-top: 1.5px solid #eee6d8;
    margin-top: 10px;
    padding-top: 14px;
    font-size: 17px;
    font-weight: 800;
    color: #1c1b1a;
}
.cart-summary .btn {
    background: linear-gradient(90deg, #c1943c, #a97b2b);
    color: #1c1b1a;
    border: none;
    padding: 15px;
    border-radius: 30px;
    font-weight: 900;
    font-size: 14px;
    letter-spacing: .06em;
    text-transform: uppercase;
    text-decoration: none;
    box-shadow: 0 8px 22px rgba(193,148,60,0.35);
    transition: transform .15s ease;
}
.cart-summary .btn:hover { transform: translateY(-2px); }
</style>

<div class="bag-hero">
    <div class="eyebrow">Review Your Selections</div>
    <h2>Your Bag</h2>
</div>

<div class="bag-body">
    <div class="container">
        <?php if (empty($cart)): ?>
            <div class="empty-state">
                <h2>Your bag is empty</h2>
                <p>Looks like you haven't added anything yet.</p>
                <a href="shop.php" class="btn" style="margin-top:20px;">Continue Shopping</a>
            </div>
        <?php else: ?>
            <form method="POST">
                <table class="cart-table">
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th></th>
                    </tr>
                    <?php foreach ($cart as $id => $item): ?>
                        <tr>
                            <td>
                                <div class="cart-item-info">
                                    <div class="mini-thumb">
                                        <?php if (file_exists('images/' . $item['image'])): ?>
                                            <img src="images/<?php echo htmlspecialchars($item['image']); ?>" style="width:100%;height:100%;object-fit:cover;">
                                        <?php else: ?>
                                            <?php echo htmlspecialchars($item['name']); ?>
                                        <?php endif; ?>
                                    </div>
                                    <span><?php echo htmlspecialchars($item['name']); ?></span>
                                </div>
                            </td>
                            <td>₹<?php echo number_format($item['price'], 2); ?></td>
                            <td><input type="number" class="qty-input" name="qty[<?php echo $id; ?>]" value="<?php echo $item['qty']; ?>" min="1"></td>
                            <td>₹<?php echo number_format($item['price'] * $item['qty'], 2); ?></td>
                            <td><a href="cart.php?remove=<?php echo $id; ?>" class="remove-link">Remove</a></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
                <button type="submit" name="update" class="btn btn-outline btn-small">Update Bag</button>
            </form>

            <div class="cart-summary">
                <div class="row"><span>Subtotal</span><span>₹<?php echo number_format($total, 2); ?></span></div>
                <div class="row"><span>Shipping</span><span>Free</span></div>
                <div class="row total"><span>Total</span><span>₹<?php echo number_format($total, 2); ?></span></div>
                <a href="checkout.php" class="btn" style="width:100%;text-align:center;display:block;margin-top:20px;">Proceed to Checkout</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>