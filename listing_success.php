<?php
include 'header.php';
?>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/list-property-enquiry.css">
<link rel="stylesheet" href="assets/css/theme.css">

<main class="success-page">
    <div class="container text-center">
        <h1>Thank You!</h1>
        <p>Your property listing has been submitted successfully. A member of our team will be in touch with you shortly.</p>
        <a href="index.php" class="btn btn-primary mt-4">Return to Home</a>
    </div>
</main>
<?php include 'footer.php'; ?>

<style>
    /* Container and Overall Layout */
body {
    background-color: #f4f7f6; /* A soft, elegant background color */
    font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    color: #333;
}

.success-page {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: calc(100vh - 200px); /* Centers content vertically, accounting for header and footer */
}

.container {
    max-width: 600px;
    padding: 40px;
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08); /* A prominent, soft shadow */
    text-align: center;
    transform: translateY(-20px); /* A slight lift for a subtle animation effect */
    opacity: 0;
    animation: fadeIn 0.8s forwards; /* Fades in the container on page load */
}

/* Key Elements */
h1 {
    font-size: 3em;
    color: #2c3e50;
    margin-bottom: 10px;
    font-weight: 300; /* Thin font weight for a modern look */
}

p {
    font-size: 1.1em;
    color: #000;
    line-height: 1.6;
    margin-bottom: 25px;
    font-weight: 300;
}

.btn-primary {
    display: inline-block;
    padding: 12px 25px;
    background-color: var(--logo-red); /* A professional blue */
    color: #fff;
    text-decoration: none;
    border-radius: 5px;
    font-size: 1em;
    font-weight: 500; /* Slightly bolder for readability */
    transition: background-color 0.3s ease, transform 0.2s ease;
}

.btn-primary:hover {
    background-color: #2980b9;
    transform: translateY(-2px);
}

/* Animations */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>