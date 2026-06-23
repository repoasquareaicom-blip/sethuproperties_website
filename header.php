<?php include 'config.php'; ?>
<?php include 'loader.php'; ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400&display=swap" rel="stylesheet">
<header class="header">
  <div class="logo">
    <a href="<?php echo BASE_URL; ?>">
      <img src="<?php echo BASE_URL; ?>assets/images/logo.png" alt="Sethu Properties Logo" />
    </a>

  </div>

  <nav class="navbar">
    <ul class="nav-links">
      <li><a href="#home" class="active">Home</a></li>
      <li><a href="#about">About</a></li>
      <li><a href="#services">Services</a></li>
      <li><a href="#how_it_works">How It Works?</a></li>
      <li><a href="#core_areas">Core Areas</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
  </nav>

  <div class="hamburger" id="hamburger">&#9776;</div>

  <div class="mobile-menu" id="mobileMenu">
    <div class="menu-header">
      <div class="menu-title">Sethu Properties</div>
    </div>
    <div class="menu-info">
      <p>Your trusted real estate partner in South Tamil Nadu.</p>
    </div>
    <ul class="menu-links">
      <li><a href="#about">About</a></li>
      <li><a href="#services">Services</a></li>
      <li><a href="#how_it_works">How It Works?</a></li>
      <li><a href="#core">Core Areas</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
    <div class="menu-footer">
      <p>📞 <a href="tel:+919500601525">+91 95006 01525</a></p>
      <p>💬 <a href="https://wa.me/919500601525" target="_blank">Chat on WhatsApp</a></p>
      <p>✉️ <a href="mailto:info@sethuproperties.com">info@sethuproperties.com</a></p>
      <p>🕒 Mon–Sat: 9 AM – 6 PM</p>
      <p>📍 <a href="https://maps.app.goo.gl/xyz">View on Map</a></p>
    </div>
    <div class="social-links">
      <a href="https://facebook.com/sethuproperties" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
      <a href="https://instagram.com/sethuproperties" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
      <a href="https://linkedin.com/company/sethuproperties" target="_blank" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
      <a href="https://youtube.com/@sethuproperties" target="_blank" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
    </div>
  </div>
  <div class="backdrop" id="backdrop"></div>
</header>
