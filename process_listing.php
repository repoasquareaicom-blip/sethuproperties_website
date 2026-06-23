<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate input
    $owner_name = mysqli_real_escape_string($conn, $_POST['owner_name']);
    $owner_email = mysqli_real_escape_string($conn, $_POST['owner_email']);
    $owner_phone = mysqli_real_escape_string($conn, $_POST['owner_phone']);
    $property_type = mysqli_real_escape_string($conn, $_POST['property_type']);
    $property_address = mysqli_real_escape_string($conn, $_POST['property_address']);
    $property_city = mysqli_real_escape_string($conn, $_POST['property_city']);
    $property_zip = mysqli_real_escape_string($conn, $_POST['property_zip']);
    $property_bedrooms = (int)$_POST['property_bedrooms'];
    $property_bathrooms = (int)$_POST['property_bathrooms'];
    $property_area = mysqli_real_escape_string($conn, $_POST['property_area']);
    $comments = mysqli_real_escape_string($conn, $_POST['comments']);

    // SQL query to insert data
    $sql = "INSERT INTO owner_listings (owner_name, owner_email, owner_phone, property_type, property_address, property_city, property_zip, property_bedrooms, property_bathrooms, property_area, comments)
            VALUES ('$owner_name', '$owner_email', '$owner_phone', '$property_type', '$property_address', '$property_city', '$property_zip', '$property_bedrooms', '$property_bathrooms', '$property_area', '$comments')";

    if (mysqli_query($conn, $sql)) {
        // Redirect to a success page
        header("Location: listing_success.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
} else {
    // If not a POST request, redirect back to the form
    header("Location: list_property.php");
    exit();
}

mysqli_close($conn);
?>