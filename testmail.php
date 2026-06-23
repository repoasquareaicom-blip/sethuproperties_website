<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer
require 'vendor/phpmailer/PHPMailer-master/src/Exception.php';
require 'vendor/phpmailer/PHPMailer-master/src/PHPMailer.php';
require 'vendor/phpmailer/PHPMailer-master/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP(); 
    $mail->Host = 'localhost'; // GoDaddy shared hosting
    $mail->SMTPAuth = false; 
    $mail->Port = 25; 

    // Sender and recipient
    $mail->setFrom('info@sethuproperties.com', 'Sethu Properties');
    $mail->addAddress('mvk.venkatesan@gmail.com', 'Test Recipient'); // Replace with your email

    // Email content
    $mail->isHTML(true);
    $mail->Subject = 'Test Email from Sethu Properties';

    // Embed logo
    $imagePath = 'assets/images/logo.png'; // Logo path
    $cid = 'sethupropertieslogo';
    $mail->addEmbeddedImage($imagePath, $cid, 'Sethu-Properties-Logo.png');

    // HTML body
    $mail->Body = "
        <h2>Hello!</h2>
        <p>This is a <strong>test email</strong> from Sethu Properties using PHPMailer.</p>
        <img src='cid:$cid' alt='Sethu Properties Logo' style='width:120px; height:auto; margin-top:10px;'>
        <p>Thank you!</p>
    ";

    // Send
    $mail->send();
    echo "Test email sent successfully!";
} catch (Exception $e) {
    echo "Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
