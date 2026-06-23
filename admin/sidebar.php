<?php
// Get the current page's filename
$current_page = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar" id="sidebar">
    
    <div class="sidebar-section">
        <h3>Real Estate</h3>
        <a href="index.php" class="<?php if ($current_page == 'index.php') { echo 'active'; } ?>">
            <i class="fa-solid fa-gauge-high"></i> Dashboard
        </a>
        <a href="properties.php" class="<?php if ($current_page == 'properties.php') { echo 'active'; } ?>">
            <i class="fa-solid fa-building"></i> Properties
        </a>
        <a href="enquiries.php" class="<?php if ($current_page == 'enquiries.php') { echo 'active'; } ?>">
            <i class="fa-solid fa-envelope"></i> Enquiries
        </a>
        <a href="listing_enquiry.php" class="<?php if ($current_page == 'listing_enquiry.php') { echo 'active'; } ?>">
            <i class="fa-solid fa-home"></i> Listing Enquiry
        </a>
         <h3>Property Management</h3>
    </div>
</div>

<style>
.sidebar-section {
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid #e0e0e0;
}

.sidebar-section h3 {
    color: #999;
    font-size: 0.9em;
    padding: 0 15px;
    margin-bottom: 10px;
    text-transform: uppercase;
}</style>