<?php 
include '../db.php';
include 'header.php'; 
include 'sidebar.php';
?>

<div class="main">
    <h1>Dashboard</h1>

    <?php
    $total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM properties"))['total'];
    $buy   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM properties WHERE status='buy'"))['total'];
    $rent  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM properties WHERE status='rent'"))['total'];
    $lease = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM properties WHERE status='lease'"))['total'];
    $enquiries = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM property_enquiries"))['total'];
    $owner_listings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM owner_listings"))['total'];
    ?>

    <div class="cards-container">
        <div class="card card-blue">
            <div class="card-icon"><i class="fa-solid fa-building"></i></div>
            <div class="card-content">
                <h3>Total Properties</h3>
                <h2><?= $total ?></h2>
            </div>
        </div>

        <div class="card card-green">
            <div class="card-icon"><i class="fa-solid fa-house"></i></div>
            <div class="card-content">
                <h3>Buy</h3>
                <h2><?= $buy ?></h2>
            </div>
        </div>

        <div class="card card-yellow">
            <div class="card-icon"><i class="fa-solid fa-key"></i></div>
            <div class="card-content">
                <h3>Rent</h3>
                <h2><?= $rent ?></h2>
            </div>
        </div>

        <div class="card card-red">
            <div class="card-icon"><i class="fa-solid fa-handshake"></i></div>
            <div class="card-content">
                <h3>Lease</h3>
                <h2><?= $lease ?></h2>
            </div>
        </div>

        <div class="card card-gray">
            <div class="card-icon"><i class="fa-solid fa-envelope"></i></div>
            <div class="card-content">
                <h3>Enquiries</h3>
                <h2><?= $enquiries ?></h2>
            </div>
        </div>
        
       <div class="card card-yellow">
            <div class="card-icon"><i class="fa-solid fa-user"></i></div>
            <div class="card-content">
                <h3>Listing Enquiries</h3>
                <h2><?= $owner_listings ?></h2>
            </div>
        </div>
    </div>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>