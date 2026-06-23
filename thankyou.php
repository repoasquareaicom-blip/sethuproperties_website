<?php
include 'header.php';

$name = htmlspecialchars($_GET['name'] ?? 'Customer');
$propertyId = intval($_GET['property_id'] ?? 0);
$propertyLink = BASE_URL . "property_details.php?id={$propertyId}";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Thank You | Sethu Properties</title>
  
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/property-details.css">
<link rel="stylesheet" href="assets/css/theme.css">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body { font-family: 'Segoe UI', Arial, sans-serif; background:#f8f9fa; margin:0; padding:0; }
    .thankyou-container {
      max-width: 700px;
      margin: 80px auto;
      background: #fff;
      padding: 40px;
      border-radius: 16px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.08);
      text-align: center;
      animation: fadeIn 0.8s ease;
      margin-top: 175px;
    }
    .thankyou-container .icon {
      font-size: 80px;
      color: #28a745; /* green success */
      margin-bottom: 20px;
    }
    .thankyou-container h1 {
      font-size: 2.2rem;
      color: #2c3e50;
      margin-bottom: 15px;
    }
    .thankyou-container p {
      font-size: 1.1rem;
      color: #555;
      margin-bottom: 20px;
    }
    .thankyou-container .btn {
      display: inline-block;
      padding: 12px 28px;
      background: #fc661f;
      color: #fff;
      font-size: 1rem;
      border-radius: 8px;
      text-decoration: none;
      transition: 0.3s;
    }
    .thankyou-container .btn:hover {
      background: #e45510;
    }
    .thankyou-container a.link {
      color:#777;
      text-decoration:none;
      display:inline-block;
      margin-top: 15px;
    }
    .thankyou-container a.link:hover {
      text-decoration: underline;
    }
    @keyframes fadeIn {
      from {opacity:0; transform: translateY(20px);}
      to {opacity:1; transform: translateY(0);}
    }
  </style>
</head>
<body>
  <div class="thankyou-container">
    <i class="fa-solid fa-circle-check icon"></i>
    <h1>Thank You, <?php echo $name; ?>!</h1>
    <p>Your enquiry has been successfully submitted. Our team will contact you soon.</p>
    <a href="properties" class="btn">← Browse More Properties</a>
    
  </div>
</body>
</html>
<?php include 'footer.php'; ?>
