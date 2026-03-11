<?php
namespace App\Services;

class SMTPMailer {
    public function __construct(private array $config) {}

    private function expect($socket, string $prefix): void {
        $response = '';
        while ($line = fgets($socket, 515)) {
            $response .= $line;
            if (preg_match('/^\d{3} /', $line)) break;
        }
        if (!str_starts_with($response, $prefix)) {
            throw new \RuntimeException('SMTP error: ' . trim($response));
        }
    }

    private function sendCmd($socket, string $cmd, string $expect): void {
        fwrite($socket, $cmd . "\r\n");
        $this->expect($socket, $expect);
    }

    public function send(string $toEmail, string $subject, string $html): bool {
        if (empty($this->config['enabled'])) return false;
        $host = $this->config['host'];
        $port = (int)$this->config['port'];
        $secure = $this->config['secure'] ?? 'tls';

        $socket = stream_socket_client($host . ':' . $port, $errno, $errstr, 15);
        if (!$socket) throw new \RuntimeException("SMTP connect failed: $errstr");

        $this->expect($socket, '220');
        $this->sendCmd($socket, 'EHLO localhost', '250');

        if ($secure === 'tls') {
            $this->sendCmd($socket, 'STARTTLS', '220');
            stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
            $this->sendCmd($socket, 'EHLO localhost', '250');
        }

        if (!empty($this->config['username'])) {
            $this->sendCmd($socket, 'AUTH LOGIN', '334');
            $this->sendCmd($socket, base64_encode($this->config['username']), '334');
            $this->sendCmd($socket, base64_encode($this->config['password']), '235');
        }

        $from = $this->config['from_email'];
        $name = $this->config['from_name'] ?: 'Event Borrowing System';

        $this->sendCmd($socket, 'MAIL FROM:<' . $from . '>', '250');
        $this->sendCmd($socket, 'RCPT TO:<' . $toEmail . '>', '250');
        $this->sendCmd($socket, 'DATA', '354');

        $message = "From: {$name} <{$from}>\r\n";
        $message .= "To: <{$toEmail}>\r\n";
        $message .= "Subject: =?UTF-8?B?" . base64_encode($subject) . "?=\r\n";
        $message .= "MIME-Version: 1.0\r\n";
        $message .= "Content-Type: text/html; charset=UTF-8\r\n\r\n";
        $message .= $html . "\r\n.";
        fwrite($socket, $message . "\r\n");
        $this->expect($socket, '250');
        $this->sendCmd($socket, 'QUIT', '221');
        fclose($socket);
        return true;
    }
}
