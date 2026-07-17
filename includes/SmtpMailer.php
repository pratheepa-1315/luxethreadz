<?php
/**
 * Minimal SMTP mailer (no external library needed).
 * Works with Gmail SMTP (smtp.gmail.com, port 587, STARTTLS, App Password).
 */
class SmtpMailer
{
    private $host;
    private $port;
    private $username;
    private $password;
    private $fromEmail;
    private $fromName;
    private $socket;

    public function __construct($host, $port, $username, $password, $fromEmail, $fromName)
    {
        $this->host = $host;
        $this->port = $port;
        $this->username = $username;
        $this->password = $password;
        $this->fromEmail = $fromEmail;
        $this->fromName = $fromName;
    }

    private function readResponse()
    {
        $data = "";
        while ($line = fgets($this->socket, 515)) {
            $data .= $line;
            if (substr($line, 3, 1) === " ") break;
        }
        return $data;
    }

    private function sendCommand($cmd)
    {
        fwrite($this->socket, $cmd . "\r\n");
        return $this->readResponse();
    }

    /**
     * Send an email. Returns true on success, or throws Exception with details on failure.
     */
    public function send($toEmail, $toName, $subject, $bodyText)
    {
        $this->socket = @fsockopen($this->host, $this->port, $errno, $errstr, 15);
        if (!$this->socket) {
            throw new Exception("Could not connect to SMTP server: $errstr ($errno)");
        }

        $this->readResponse();
        $this->sendCommand("EHLO localhost");
        $this->sendCommand("STARTTLS");

        if (!stream_socket_enable_crypto($this->socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
            throw new Exception("Failed to enable TLS encryption.");
        }

        $this->sendCommand("EHLO localhost");
        $this->sendCommand("AUTH LOGIN");
        $this->sendCommand(base64_encode($this->username));
        $authResp = $this->sendCommand(base64_encode($this->password));

        if (strpos($authResp, "235") === false) {
            fclose($this->socket);
            throw new Exception("SMTP authentication failed. Check email/app password. Response: " . trim($authResp));
        }

        $this->sendCommand("MAIL FROM:<{$this->fromEmail}>");
        $rcptResp = $this->sendCommand("RCPT TO:<{$toEmail}>");

        if (strpos($rcptResp, "250") === false) {
            fclose($this->socket);
            throw new Exception("Recipient rejected: " . trim($rcptResp));
        }

        $this->sendCommand("DATA");

        $headers = "From: {$this->fromName} <{$this->fromEmail}>\r\n";
        $headers .= "To: {$toName} <{$toEmail}>\r\n";
        $headers .= "Subject: {$subject}\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        // Escape lines starting with a single dot (SMTP data termination rule)
        $escapedBody = str_replace("\n.", "\n..", $bodyText);

        $message = $headers . "\r\n" . $escapedBody . "\r\n.";
        $dataResp = $this->sendCommand($message);

        $this->sendCommand("QUIT");
        fclose($this->socket);

        if (strpos($dataResp, "250") === false) {
            throw new Exception("Message not accepted by server: " . trim($dataResp));
        }

        return true;
    }
}
