<?php
namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class MailService {
    private $mail;
    
    public function __construct() {
        $this->mail = new PHPMailer(true);
        $this->setupGmail(); // Or your SMTP config
    }
    
    private function setupGmail() {
        $this->mail->isSMTP();
        $this->mail->Host = 'smtp.gmail.com';
        $this->mail->SMTPAuth = true;
        $this->mail->Username = 'leandernippa@gmail.com'; // ← CHANGE THIS
        $this->mail->Password = 'wmpb oayz daks itxw';    // ← CHANGE THIS
        $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $this->mail->Port = 587;
        $this->mail->setFrom('leandernippa@gmail.com', 'No-reply');
        $this->mail->CharSet = 'UTF-8';

        $this->mail->addCustomHeader('X-Mailer', 'YourApp v1.0');
    $this->mail->Priority = 3;
    }
    
    public function sendVerificationEmail($userData, $token) {
        $verifyLink = BASE_URL . "index.php?url=Users/verify&token=" . $token;
        
        $body =  "
<html>
<body style='font-family: Arial, sans-serif;'>
    <h2 style='color: #333;'>Account Created Successfully!</h2>
    
    <p>Hi " . htmlspecialchars($userData['username']) . ",</p>
    
    <p>We've created your account. Please verify your email:</p>
    
    <p style='text-align: center;'>
        <a href='" . htmlspecialchars($verifyLink) . "' style='background: #007bff; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; font-weight: bold;'>
            Verify My Email
        </a>
    </p><br>
    <p> Or Copy Link: $verifyLink</p> 
    <hr>

    <p style='color: #666; font-size: 14px;'>
        <strong>Need help?</strong> Contact support@yourdomain.com<br>
        © 2024 Your Company. All rights reserved.
    </p>
</body>
</html>
";
        
        return $this->send($userData['email'], 'Verify Your Account', $body);
    }
    
    private function send($to, $subject, $body) {
        try {
            $this->mail->clearAddresses();
            $this->mail->addAddress($to);
            $this->mail->isHTML(true);
            $this->mail->Subject = $subject;
            $this->mail->Body = $body;
            return $this->mail->send() ? ['success' => true] : ['success' => false];
        } catch (Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
}