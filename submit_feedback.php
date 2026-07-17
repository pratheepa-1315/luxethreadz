<?php
require_once 'config/db.php';
require_once 'config/twilio.php';
require_once 'includes/WhatsAppSender.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $rating = intval($_POST['rating'] ?? 0);
    $message = trim($_POST['message'] ?? '');

    if ($name !== '' && $message !== '' && $rating >= 1 && $rating <= 5) {
        $stmt = $conn->prepare("INSERT INTO feedback (name, rating, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sis", $name, $rating, $message);
        $stmt->execute();

        try {
            $stars = str_repeat("⭐", $rating);
            $waMsg = "📝 New Feedback Received!\n\n"
                . "Name: {$name}\n"
                . "Rating: {$stars}\n"
                . "Message: {$message}";
            WhatsAppSender::send("916369204295", $waMsg);
        } catch (Exception $e) {
            error_log("Feedback WhatsApp failed: " . $e->getMessage());
        }
    }
}

$orderId = intval($_POST['order_id'] ?? 0);
header("Location: order_success.php?order_id={$orderId}&feedback=1");
exit;