<?php
// ============================================================
// TWILIO WHATSAPP CONFIGURATION
// ============================================================
// Get these from https://console.twilio.com (Account Dashboard)
// ------------------------------------------------------------

define('TWILIO_ACCOUNT_SID', '');
define('TWILIO_AUTH_TOKEN', '');

// This is Twilio's shared WhatsApp Sandbox number - do not change
// unless you have your own approved WhatsApp Business number.
define('TWILIO_WHATSAPP_FROM', 'whatsapp:+14155238886');

// Default country code to prepend if customer enters phone without one.
// Change to match your country (e.g. '+91' for India, '+1' for US).
define('DEFAULT_COUNTRY_CODE', '+91');
