<?php
include 'db.php';

// Function to generate a unique ID (UUID v4)
function generateUUID() {
    // Generate 16 bytes (128 bits) of random data
    $data = random_bytes(16);

    // Set version to 0100 (UUID v4)
    $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
    // Set bits 6-7 to 10
    $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);

    // Convert to hexadecimal format
    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
}

// Fetch all properties
$result = mysqli_query($conn, "SELECT id FROM properties");

while ($row = mysqli_fetch_assoc($result)) {
    $uuid = generateUUID();

    // Update the property row with the UUID
    mysqli_query($conn, "UPDATE properties SET slug='$uuid' WHERE id={$row['id']}");
}

echo "UUID slugs updated successfully!";
?>
