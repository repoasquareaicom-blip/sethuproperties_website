<?php
include 'db.php';
include 'header.php';
?>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/list-property-enquiry.css">
<link rel="stylesheet" href="assets/css/theme.css">
<link rel="stylesheet" href="assets/css/form-styles.css"> <main class="list-property-page">
    <div class="container form-container">
        <h1>Looking to Sell or Rent Your Home? We Can Help.</h1>
        <p>List your property with us and reach thousands of qualified buyers and tenants effortlessly.</p>

        <form action="process_listing.php" method="POST" class="property-form">
            
            <div class="form-section">
                <h2>Your Information</h2>
                <input type="text" name="owner_name" placeholder="Your Full Name" required>
                <input type="email" name="owner_email" placeholder="Your Email" required>
                <input type="tel" name="owner_phone" placeholder="Your Phone Number" required>
            </div>

            <div class="form-section">
                <h2>Property Details</h2>
                <select name="property_type" required>
                    <option value="">Select Property Type</option>
                    <option value="House">House</option>
                    <option value="Apartment">Apartment</option>
                    <option value="Condo">Condo</option>
                    <option value="Land">Land</option>
                </select>
                <input type="text" name="property_address" placeholder="Property Address" required>
                <input type="text" name="property_city" placeholder="City" required>
                <input type="text" name="property_zip" placeholder="Zip/Postal Code" required>
                <div class="form-row">
                    <input type="number" name="property_bedrooms" placeholder="Bedrooms">
                    <input type="number" name="property_bathrooms" placeholder="Bathrooms">
                </div>
                <input type="text" name="property_area" placeholder="Area (e.g., 1200 sq ft)">
            </div>

            <div class="form-section">
                <h2>Additional Comments</h2>
                <textarea name="comments" rows="5" placeholder="Any additional information you'd like to share about the property..."></textarea>
            </div>

            <button type="submit" class="submit-btn">Submit Your Listing</button>
        </form>
    </div>
</main>

<?php include 'footer.php'; ?>