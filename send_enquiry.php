<?php
include 'db.php';
include 'config.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // --- 1. reCAPTCHA validation ---
    $recaptchaSecret = "6LcTcLwrAAAAAPwf8MXhkXtPZvNiVL_8rGZbvX4-";
    $recaptchaResponse = $_POST['g-recaptcha-response'] ?? '';
    if (!$recaptchaResponse) die("Please verify that you are not a robot.");

    $verifyUrl = 'https://www.google.com/recaptcha/api/siteverify';
    $response = file_get_contents($verifyUrl . '?secret=' . $recaptchaSecret . '&response=' . $recaptchaResponse);
    $responseData = json_decode($response);
    if (!$responseData->success) die("reCAPTCHA verification failed.");

    // --- 2. Sanitize inputs ---
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $phone   = trim($_POST['phone']);
    $message = trim($_POST['message']);

    if (empty($name) || empty($email) || empty($phone) || empty($message)) {
        die("All fields are required.");
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) die("Invalid email.");
    $propertyId = $_POST['ref'];

    // --- 3. Store in database ---
    $stmt = $conn->prepare("
        INSERT INTO property_enquiries (property_slug, name, email, phone, message, created_at)
        VALUES (?, ?, ?, ?, ?, NOW())
    ");

    $stmt->bind_param("sssss", $propertyId, $name, $email, $phone, $message);
    $stmt->execute();
    $stmt->close();


    // --- 4. Property details from hidden form inputs ---
    
    $propertyTitle  = htmlspecialchars($_POST['property_title'] ?? '');
    $propertyPrice  = htmlspecialchars($_POST['property_price'] ?? '');
    $propertyAddress= htmlspecialchars($_POST['property_address'] ?? '');
    $propertyImage  = htmlspecialchars($_POST['property_image'] ?? '');

    // URL to property details page (for customer)
    $propertyLink   = BASE_URL . "property_details.php?ref={$propertyId}";

    // --- 5. Email Templates ---
    $adminBody = "
    <html>
    <head>
      <style>
        body { font-family: Arial, sans-serif; background:#f9f9f9; margin:0; padding:0; color:#333; }
        .container { max-width:600px; margin:20px auto; background:#fff; padding:20px; border-radius:8px; }
        h2 { color:#2a2a2a; margin-bottom:15px; }
        p { line-height:1.5; margin:5px 0; }
        .property { background:#f1f1f1; padding:10px; border-radius:6px; margin-top:15px; }
        @media(max-width:600px){ .container{width:95%; padding:15px;} }
      </style>
    </head>
    <body>
      <div class='container'>
        <h2>New Property Enquiry - Sethu Properties</h2>
        <p><strong>Property ID:</strong> {$propertyId}</p>
        <p><strong>Customer Name:</strong> {$name}</p>
        <p><strong>Email:</strong> {$email}</p>
        <p><strong>Phone:</strong> {$phone}</p>
        <p><strong>Message:</strong><br>{$message}</p>
        <div class='property'>
          <h3>Property Details</h3>
          <p><strong>Title:</strong> {$propertyTitle}</p>
          <p><strong>Price:</strong> {$propertyPrice}</p>
          <p><strong>Location:</strong> {$propertyAddress}</p>
        </div>
      </div>
    </body>
    </html>
    ";

    $customerBody = "
    <html>
    <head>
      <style>
        body { font-family: Arial, sans-serif; background:#f9f9f9; margin:0; padding:0; color:#333; }
        .container { max-width:600px; margin:20px auto; background:#fff; padding:20px; border-radius:8px; text-align:center; }
        h2 { color:#2a2a2a; margin-bottom:15px; }
        p { line-height:1.5; margin:5px 0; }
        .property { background:#f1f1f1; padding:10px; border-radius:6px; margin-top:15px; text-align:left; }
        .property img { width:100%; max-height:200px; object-fit:cover; border-radius:6px; margin-bottom:10px; }
        .button { display:inline-block; padding:10px 20px; background:rgba(252, 102, 31); color:#fff!important; text-decoration:none; border-radius:6px; margin-top:10px; }
        .footer { font-size:12px; color:#666; margin-top:20px; }
        @media(max-width:600px){ .container{width:95%; padding:15px;} .property img{max-height:150px;} }
      </style>
    </head>
    <body>
      <div class='container'>
        <img src='" . BASE_URL . "assets/images/logo.png' alt='Sethu Properties' style='max-width:300px; margin-bottom:15px;'/>
        <h2>Thank you {$name}!</h2>
        <p>We have received your enquiry regarding the following property. Our team will contact you shortly.</p>
        <div class='property'>
          <img src='{$propertyImage}' alt='Property Image'>
          <h3>{$propertyTitle}</h3>
          <p><strong>Price:</strong> {$propertyPrice}</p>
          <p><strong>Location:</strong> {$propertyAddress}</p>
          <a class='button' href='{$propertyLink}'>View Property</a>
        </div>
        <p><strong>Your Message:</strong><br>{$message}</p>
        <div class='footer'>
          This is an automated email from Sethu Properties. Please do not reply.
        </div>
      </div>
    </body>
    </html>
    ";

    // --- 6. Call mail API ---
    function sendMailApi($mailData){
        $ch = curl_init('https://asquareai.com/sethupropertiesxx/mail_api.php'); 
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($mailData));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        $response = curl_exec($ch);
        curl_close($ch);
        return json_decode($response, true);
    }

    $adminResp = sendMailApi([
        'to' => 'info@asquareai.com',
        'subject' => 'New Property Enquiry',
        'body' => $adminBody,
        'replyTo' => $email
    ]);

    $custResp = sendMailApi([
        'to' => $email,
        'subject' => 'Thank you for your enquiry',
        'body' => $customerBody,
        'replyTo' => 'info@asquareai.com'
    ]);

    if($adminResp['status']=='success' && $custResp['status']=='success'){
        if ($adminResp['status'] == 'success' && $custResp['status'] == 'success') {
            header("Location: thankyou.php?name=" . urlencode($name) . "&property_id={$propertyId}");
            exit;
        } else {
            header("Location: error.php?msg=" . urlencode("Mail sending failed. Please try again later."));
            exit;
        }
    } else {
        echo "<script>alert('Mail sending failed. Please try again later.'); window.location.href='javascript:history.back()';</script>";
    }

} else {
    die("Invalid request.");
}
