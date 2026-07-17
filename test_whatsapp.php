<?php
// Standalone test script - visit this directly in your browser to test
// WhatsApp sending without placing a real order.
// URL: http://localhost/ecommerce/test_whatsapp.php

require_once 'config/twilio.php';
require_once 'includes/WhatsAppSender.php';

// CHANGE THIS to your own phone number (the one that joined the sandbox)
$testPhone = "9876543210"; // <-- put your real number here, no spaces

echo "<h2>Testing WhatsApp send...</h2>";
echo "<p>Sending to: " . htmlspecialchars($testPhone) . "</p>";

try {
    WhatsAppSender::send($testPhone, "🎉 This is a test message from Luxe Threads!");
    echo "<p style='color:green; font-weight:bold;'>SUCCESS! Check your WhatsApp.</p>";
} catch (Exception $e) {
    echo "<p style='color:red; font-weight:bold;'>FAILED: " . htmlspecialchars($e->getMessage()) . "</p>";
}
