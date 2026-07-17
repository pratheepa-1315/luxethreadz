<?php
require_once 'config/db.php';
require_once 'config/mail.php';
require_once 'config/twilio.php';
require_once 'includes/SmtpMailer.php';
require_once 'includes/WhatsAppSender.php';
$basePath = "";
$pageTitle = "Checkout";

// Must be logged in to checkout
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    header("Location: cart.php");
    exit;
}

$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['qty'];
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name']);
    $address = trim($_POST['address']);
    $phone = trim($_POST['phone']);

    if ($fullName === '' || $address === '' || $phone === '') {
        $error = "Please fill all delivery details.";
    } else {
        $conn->begin_transaction();
        try {
            $stmt = $conn->prepare("INSERT INTO orders (user_id, full_name, address, phone, total) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("isssd", $_SESSION['user_id'], $fullName, $address, $phone, $total);
            $stmt->execute();
            $orderId = $conn->insert_id;

            $itemStmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, price) VALUES (?, ?, ?, ?, ?)");
            foreach ($cart as $productId => $item) {
                $itemStmt->bind_param("iisid", $orderId, $productId, $item['name'], $item['qty'], $item['price']);
                $itemStmt->execute();

                // reduce stock
                $conn->query("UPDATE products SET stock = stock - {$item['qty']} WHERE id = {$productId} AND stock >= {$item['qty']}");
            }

            $conn->commit();

            // ---- Send confirmation emails (customer + admin) ----
            $userStmt = $conn->prepare("SELECT email FROM users WHERE id = ?");
            $userStmt->bind_param("i", $_SESSION['user_id']);
            $userStmt->execute();
            $userRow = $userStmt->get_result()->fetch_assoc();
            $customerEmail = $userRow['email'] ?? null;

            $orderRef = "#LT" . str_pad($orderId, 5, '0', STR_PAD_LEFT);
            $itemsText = "";
            foreach ($cart as $item) {
                $itemsText .= "- {$item['name']} x{$item['qty']} : ₹" . number_format($item['price'] * $item['qty'], 2) . "\n";
            }

            $customerBody = "Hi {$fullName},\n\n"
                . "Thank you for your order! Here are your order details:\n\n"
                . "Order Reference: {$orderRef}\n"
                . $itemsText
                . "\nTotal: ₹" . number_format($total, 2) . " (Cash on Delivery)\n\n"
                . "Delivery Address:\n{$address}\n\n"
                . "We'll deliver your pieces soon.\n\nThank you for shopping with Luxe Threads!";

            $adminBody = "New order received!\n\n"
                . "Order Reference: {$orderRef}\n"
                . "Customer: {$fullName} ({$customerEmail})\n"
                . "Phone: {$phone}\n\n"
                . $itemsText
                . "\nTotal: ₹" . number_format($total, 2) . "\n\n"
                . "Delivery Address:\n{$address}";

            $mailer = new SmtpMailer(SMTP_HOST, SMTP_PORT, SMTP_USERNAME, SMTP_PASSWORD, SMTP_FROM_EMAIL, SMTP_FROM_NAME);

            try {
                if ($customerEmail) {
                    $mailer->send($customerEmail, $fullName, "Your Luxe Threads Order {$orderRef}", $customerBody);
                }
            } catch (Exception $e) {
                error_log("Customer email failed: " . $e->getMessage());
            }

            try {
                $mailer->send(ADMIN_NOTIFY_EMAIL, "Luxe Threads Admin", "New Order {$orderRef}", $adminBody);
            } catch (Exception $e) {
                error_log("Admin email failed: " . $e->getMessage());
            }
            // ---- End email sending ----

            // ---- Send WhatsApp confirmation ----
            try {
                $whatsappMsg = "🎉 Order Received!\n\n"
                    . "Order Ref: {$orderRef}\n"
                    . "Name: {$fullName}\n"
                    . "Address: {$address}\n\n"
                    . $itemsText
                    . "\nTotal: ₹" . number_format($total, 2) . " (Cash on Delivery)\n\n"
                    . "Thank you for shopping with Luxe Threads! 🛍️";

                WhatsAppSender::send($phone, $whatsappMsg);
            } catch (Exception $e) {
                error_log("WhatsApp send failed: " . $e->getMessage());
            }
            // ---- End WhatsApp sending ----

            unset($_SESSION['cart']);
            header("Location: order_success.php?order_id=" . $orderId);
            exit;
        } catch (Exception $e) {
            $conn->rollback();
            $error = "Something went wrong placing your order. Please try again.";
        }
    }
}

include 'includes/header.php';
?>
<style>
.checkout-hero {
    position: relative;
    padding: 60px 20px 80px;
    overflow: hidden;
}
.checkout-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(rgba(28,27,26,0.55), rgba(28,27,26,0.85));
    z-index: 1;
}
.checkout-hero .bg-grid {
    position: absolute;
    inset: 0;
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    grid-template-rows: repeat(3, 1fr);
    gap: 2px;
    z-index: 0;
}
.checkout-hero .bg-grid div {
    background-size: cover;
    background-position: center;
    filter: grayscale(20%);
}

.form-page {
    max-width: 620px;
    margin: 0 auto;
    padding: 0 20px;
    position: relative;
    z-index: 2;
}
.form-page h1 {
    font-family:'Playfair Display', serif;
    font-weight: 900;
    font-style: italic;
    font-size: 44px;
    margin-bottom: 10px;
    background: linear-gradient(90deg, #f2ede3 0%, #e8c785 50%, #c1943c 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.form-page .sub { color:#e8e2d5; font-size:16px; margin-bottom: 32px; }
.form-page .sub strong { color:#e8c785; }

.form-page .field { margin-bottom: 22px; }
.form-page .field label {
    display:block;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: #cfc9bd;
    margin-bottom: 8px;
}
.form-page .field input,
.form-page .field textarea {
    width: 100%;
    box-sizing: border-box;
    padding: 15px 18px;
    border: none;
    border-radius: 14px;
    font-size: 15px;
    font-family: inherit;
    background: rgba(255,255,255,0.96);
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    transition: transform .15s ease;
}
.form-page .field input:focus,
.form-page .field textarea:focus {
    outline: none;
    transform: scale(1.01);
    box-shadow: 0 0 0 3px #c1943c, 0 6px 20px rgba(0,0,0,0.15);
}

.form-page .btn {
    display: block;
    width: 100%;
    background: linear-gradient(90deg, #c1943c, #a97b2b);
    color: #1c1b1a;
    border: none;
    padding: 17px;
    border-radius: 30px;
    font-weight: 900;
    font-size: 15px;
    letter-spacing: .1em;
    text-transform: uppercase;
    cursor: pointer;
    transition: transform .15s ease;
    box-shadow: 0 8px 24px rgba(193,148,60,0.4);
}
.form-page .btn:hover { transform: translateY(-3px); }

.form-page .alert {
    background: rgba(253,236,234,0.95);
    color: #a3452f;
    padding: 12px 16px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-size: 14px;
}
</style>

<div class="checkout-hero">
    <div class="bg-grid">
        <div style="background-image:url('images/blazer1.jpg')"></div>
        <div style="background-image:url('images/dress1.jpg')"></div>
        <div style="background-image:url('images/shirt1.jpg')"></div>
        <div style="background-image:url('images/denim1.jpg')"></div>
        <div style="background-image:url('images/scarf1.jpg')"></div>
        <div style="background-image:url('images/sweater1.jpg')"></div>
        <div style="background-image:url('images/shoes1.jpg')"></div>
        <div style="background-image:url('images/tee1.jpg')"></div>
        <div style="background-image:url('images/blazer1.jpg')"></div>
        <div style="background-image:url('images/dress1.jpg')"></div>
        <div style="background-image:url('images/shirt1.jpg')"></div>
        <div style="background-image:url('images/denim1.jpg')"></div>
        <div style="background-image:url('images/scarf1.jpg')"></div>
        <div style="background-image:url('images/sweater1.jpg')"></div>
        <div style="background-image:url('images/shoes1.jpg')"></div>
        <div style="background-image:url('images/tee1.jpg')"></div>
        <div style="background-image:url('images/blazer1.jpg')"></div>
        <div style="background-image:url('images/dress1.jpg')"></div>
    </div>

    <div class="form-page">
        <h1>Checkout</h1>
        <p class="sub">Total payable: <strong>₹<?php echo number_format($total, 2); ?></strong> (Cash on Delivery)</p>

        <?php if ($error): ?><div class="alert"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

        <form method="POST">
            <div class="field">
                <label>Full Name</label>
                <input type="text" name="full_name" value="<?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?>" required>
            </div>
            <div class="field">
                <label>Delivery Address</label>
                <textarea name="address" required></textarea>
            </div>
            <div class="field">
                <label>Phone Number</label>
                <input type="text" name="phone" required>
            </div>
            <button type="submit" class="btn">Place Order</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>