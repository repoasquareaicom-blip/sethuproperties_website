<?php
include '../db.php';
include 'header.php'; // Include header to check for admin session
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Get the image path to delete the file from the server
    $sql = "SELECT image_path FROM property_gallery WHERE id = '$id'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    $image_path = $row['image_path'];
    
    // Delete the record from the database
    $delete_sql = "DELETE FROM property_gallery WHERE id = '$id'";
    if (mysqli_query($conn, $delete_sql)) {
        // Delete the physical file from the server
        if (file_exists($image_path)) {
            unlink($image_path);
        }
        header("Location: " . $_SERVER['HTTP_REFERER']); // Redirect back to the previous page
        exit;
    } else {
        echo "Error deleting image: " . mysqli_error($conn);
    }
} else {
    header("Location: properties.php");
    exit;
}
?>