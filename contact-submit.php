<?php
include('db.php');
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/phpmailer/PHPMailer-master/src/Exception.php';
require 'vendor/phpmailer/PHPMailer-master/src/PHPMailer.php';
require 'vendor/phpmailer/PHPMailer-master/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name    = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email   = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone   = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $message = mysqli_real_escape_string($conn, trim($_POST['message']));

    // Basic validation
    if ($name === "" || $email === "" || $phone === "" || $message === "") {
        echo "<div class='error-msg'>All fields are required.</div>";
        exit;
    }

    if (!preg_match("/^[6-9][0-9]{9}$/", $phone)) {
        echo "<div class='error-msg'>Enter a valid 10-digit Indian mobile number.</div>";
        exit;
    }

    // Save to database
    $sql = "INSERT INTO contact_queries (name, email, phone, message) VALUES ('$name', '$email', '$phone', '$message')";
    if (!mysqli_query($conn, $sql)) {
        echo "<div class='error-msg'>Database error. Please try again.</div>";
        exit;
    }

    // PHPMailer instance
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'localhost';
        $mail->SMTPAuth = false;
        $mail->Port = 25;

        // Admin Notification Email
        $mail->setFrom('info@sethuproperties.com', 'Sethu Properties');
        $mail->addAddress('info@sethuproperties.com', 'Sethu Admin');
                            
        $mail->isHTML(true);
        $mail->Subject = "New Contact Query from $name";

        $adminBody = "
            <h3>New Contact Query Received</h3>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Phone:</strong> +91 $phone</p>
            <p><strong>Message:</strong><br>$message</p>
        ";
        $mail->Body = $adminBody;
        $mail->send();
        $mail->clearAddresses(); // clear for next mail

        // Client Thank You Email
        $mail->addAddress($email, $name);

        $mail->isHTML(true);
        $mail->Subject = "Thank You for Contacting Sethu Properties";

        // Embed logo
        $imagePath = 'assets/images/logo.png';
        $cid = 'sethupropertieslogo';
        $mail->addEmbeddedImage($imagePath, $cid, 'Sethu-Properties-Logo.png');

        $clientBody = "
        <div style='font-family: Arial, sans-serif; max-width:600px; margin:auto; padding:30px; background:#f8fafc; border-radius:12px; text-align:center; box-shadow:0 10px 30px rgba(0,0,0,0.08)'>
            <img src='cid:$cid' alt='Sethu Properties Logo' style='width:75%; height:auto; margin-bottom:20px;'>
            <h2 style='color:#2f855a; margin-bottom:15px;'>Thank You, $name!</h2>
            <p style='color:#555; font-size:15px; line-height:1.6; margin-bottom:20px;'>
                We’ve received your enquiry. Our expert team will contact you shortly with personalized property solutions.
            </p>
            <a href='https://sethuproperties.com' style='display:inline-block; padding:12px 25px; background:#004466; color:#fff; text-decoration:none; border-radius:6px; font-weight:bold;'>Visit Our Website</a>
            <p style='margin-top:20px; color:#777; font-size:13px;'>— Sethu Properties</p>
        </div>
        ";

        $mail->Body = $clientBody;
        $mail->send();

        // Return modern inline thank-you card for AJAX
       echo "
            <div class='thank-you-card'>
            <div class='thank-icon'>
                <i class='fa fa-check'></i>
            </div>
            <h3>Thank You for Reaching Out</h3>
            <p>
                We’ve received your enquiry.<br>
                Our team will get in touch shortly with personalized property solutions.
            </p>
            <span class='brand-sign'>— Sethu Properties</span>
            </div>
            ";


    } catch (Exception $e) {
        echo "<div class='error-msg'>Email could not be sent. Mailer Error: {$mail->ErrorInfo}</div>";
    }

    mysqli_close($conn);
}
?>
