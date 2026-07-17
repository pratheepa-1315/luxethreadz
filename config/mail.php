<?php
// ============================================================
// EMAIL / SMTP CONFIGURATION
// ============================================================
// Uses Gmail SMTP. The password below is a Gmail "App Password"
// (NOT your normal Gmail password). Generate one at:
// https://myaccount.google.com/apppasswords
// ------------------------------------------------------------

define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'priyaselvi01ppo877188@gmail.com');
define('SMTP_PASSWORD', 'hunyzmwcnadosuev'); // app password, spaces removed
define('SMTP_FROM_EMAIL', 'priyaselvi01ppo877188@gmail.com');
define('SMTP_FROM_NAME', 'Luxe Threads');

// Where admin order-notification emails should be sent.
// Change this if you want a different inbox to receive admin alerts.
define('ADMIN_NOTIFY_EMAIL', 'priyaselvi01ppo877188@gmail.com');
