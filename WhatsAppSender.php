<?php
/**
 * Minimal Twilio WhatsApp sender using cURL + Twilio REST API.
 * No Composer / SDK installation needed.
 */
class WhatsAppSender
{
    /**
     * Send a WhatsApp message via Twilio.
     * Returns true on success, throws Exception with details on failure.
     */
    public static function send($toPhone, $messageBody)
    {
        // Normalize phone number: add default country code if missing.
        $toPhone = trim($toPhone);
        if (substr($toPhone, 0, 1) !== '+') {
            $toPhone = DEFAULT_COUNTRY_CODE . preg_replace('/^0+/', '', $toPhone);
        }

        $url = "https://api.twilio.com/2010-04-01/Accounts/" . TWILIO_ACCOUNT_SID . "/Messages.json";

        $data = [
            'From' => TWILIO_WHATSAPP_FROM,
            'To'   => 'whatsapp:' . $toPhone,
            'Body' => $messageBody,
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_USERPWD, TWILIO_ACCOUNT_SID . ':' . TWILIO_AUTH_TOKEN);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // Note: disabled for local XAMPP/Windows testing where the CA cert
        // bundle is often missing. Not recommended for a real production server.
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            throw new Exception("cURL error: " . $curlError);
        }

        if ($httpCode >= 200 && $httpCode < 300) {
            return true;
        }

        throw new Exception("Twilio API error (HTTP {$httpCode}): " . $response);
    }
}
