<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . 'vendor/phpmailer/PHPMailer-master/src/Exception.php';
require __DIR__ . 'vendor/phpmailer/PHPMailer-master/src/PHPMailer.php';
require __DIR__ . 'vendor/phpmailer/PHPMailer-master/src/SMTP.php';

header('Content-Type: application/json');

// Log function
function logMailApi($message){
    $logFile = __DIR__ . '/mail_api.log';
    $date = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[$date] $message\n", FILE_APPEND);
}

// Read JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    logMailApi("No input received");
    echo json_encode(['status'=>'error','message'=>'No input received']);
    exit;
}

$name = trim($input['name'] ?? '');
$email = trim($input['to'] ?? '');
$subject = trim($input['subject'] ?? '');
$body = trim($input['body'] ?? '');
$replyTo = trim($input['replyTo'] ?? '');

if(empty($email) || empty($subject) || empty($body)){
    logMailApi("Missing fields: " . json_encode($input));
    echo json_encode(['status'=>'error','message'=>'Missing fields']);
    exit;
}


try {
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = 'mail.asquareai.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'info@asquareai.com';
    $mail->Password   = 'iu#W6!IsNhP0C=_q';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom('info@asquareai.com','A Square AI Website');
    $mail->addAddress($email);

    if($replyTo) $mail->addReplyTo($replyTo);

    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body    = $body;
    $mail->AltBody = strip_tags($body);

    $mail->send();
    logMailApi("Email sent to $email successfully");
    echo json_encode(['status'=>'success','message'=>'Email sent']);
} catch(Exception $e){
    logMailApi("Mailer Error to $email: {$mail->ErrorInfo}");
    echo json_encode(['status'=>'error','message'=>"Mailer Error: {$mail->ErrorInfo}"]);
}
