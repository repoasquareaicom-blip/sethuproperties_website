<?php
include 'db.php';
include 'header.php';

if (!isset($_GET['ref'])) {
    die("Invalid property ref ID.");
}

$property_slug = $_GET['ref'];

// Fetch property
$sql = "SELECT * FROM properties WHERE slug = '$property_slug'";
$result = mysqli_query($conn, $sql);
$property = mysqli_fetch_assoc($result);

if (!$property) {
    die("Property not found.");
}

// Fetch gallery images
$gallery_sql = "SELECT * FROM property_gallery WHERE slug = '$property_slug'";
$gallery_result = mysqli_query($conn, $gallery_sql);
$gallery_images = [];
while ($row = mysqli_fetch_assoc($gallery_result)) {
    $gallery_images[] = $row['image_path'];
}

// Fetch similar properties
$property_type = $property['type'];
$property_city = $property['city'];
$current_slug = $property['slug'];

$similar_sql = "SELECT * FROM properties 
                WHERE type = '$property_type' 
                AND city = '$property_city' 
                AND slug != '$current_slug' 
                ORDER BY RAND() LIMIT 3"; 

$similar_result = mysqli_query($conn, $similar_sql);
$similar_properties = [];
while ($row = mysqli_fetch_assoc($similar_result)) {
    $similar_properties[] = $row;
}
?>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/property-details.css">
<link rel="stylesheet" href="assets/css/theme.css">

<style>
    /* CSS styles for layout, gallery, and recently viewed cards */

    /* Overall page container, applies the 15% side spacing on desktop */
    .property-details-page {
        padding: 0 15%;
    }

    /* Main content layout using Flexbox */
    .property-content-layout {
        display: flex;
        justify-content: center;
        align-items: flex-start;
        max-width: 1400px;
        margin: 0 auto;
        gap: 40px;
        padding: 20px 0;
    }

    /* Left Column: Property Details */
    .property-details-main {
        flex-basis: 65%;
    }

    /* Right Column: Sidebar */
    .property-details-sidebar {
        flex-basis: 35%;
        position: relative;
        padding-left: 40px;
    }

    /* Vertical Separator */
    .property-details-sidebar::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 1px;
        background-color: #ddd;
    }

    /* Headings and Titles */
    h1.property-title {
        font-size: 2em; /* Reduced size */
        color: #333;
        margin-bottom: 10px;
        font-weight: 400; /* Slightly bolder for hierarchy */
    }

    .section-title,
    .property-amenities h3,
    .property-description h3 {
        font-size: 1.5em; /* Reduced size for sub-headings */
        color: #555;
        border-bottom: 1px solid #eee; /* Thinner border */
        padding-bottom: 8px;
        margin-bottom: 15px;
        font-weight: 400;
    }

    /* General Styling for Images and Buttons */
    .property-gallery {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
    }

    .gallery-thumb {
        width: 100%;
        max-width: 200px;
        height: auto;
        object-fit: cover;
        border-radius: 8px;
        cursor: pointer;
        transition: transform 0.2s;
    }

    .gallery-thumb:hover {
        transform: scale(1.02);
    }

   .interest-btn {
    display: inline-block;
    padding: 15px 40px; /* Larger padding for a more substantial button */
    background-color: var(--logo-red); /* A sophisticated gold color */
    color: #fff;
    text-decoration: none;
    font-family: 'Montserrat', sans-serif;
    font-weight: 600;
    border-radius: 50px; /* A pill shape for a contemporary touch */
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1.5px;
}

.interest-btn:hover {
    background-color: var(--logo-blue); /* Darker gold on hover */
    transform: translateY(-2px); /* Lifts the button slightly on hover */
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.interest-btn:active {
    transform: translateY(1px); /* A subtle press effect on click */
}

    /* Similar Properties Section (Now full-width) */
    .similar-properties-section {
        
        margin-top: 40px;
        margin-bottom: 40px;
        padding: 0 15%; /* Matches the overall page padding */
        padding-top:15px;
        max-width: 1400px;
        margin-left: auto;
        margin-right: auto;
        
    }

    .similar-list {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between; /* Distributes cards evenly */
        gap: 20px;
    }

    .similar-card {
        flex-basis: calc(33.333% - 20px); /* 3 cards per row, accounting for gap */
        display: block;
        text-decoration: none;
        color: #333;
        border: 1px solid #ddd;
        border-radius: 8px;
        overflow: hidden;
        transition: box-shadow 0.3s ease;
    }
    
    .similar-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .similar-card-image {
        width: 100%; /* Full width within the card */
        height: 180px; /* Fixed height for consistency */
        object-fit: cover;
    }

    .similar-card-content {
        padding: 15px;
    }

    .similar-card-content h3 {
        font-size: 1.1em;
        margin: 0 0 5px;
        font-weight: 500;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .similar-card-content p {
        font-size: 0.9em;
        margin: 0;
        color: #555;
    }

    .similar-meta {
        font-size: 0.8em;
        color: #888;
    }

    /* Recently Viewed Section (Now the only item in the sidebar) */
    .recent-card {
        text-align: left;
        display: flex;
        align-items: center;
        text-decoration: none;
        color: #333;
        border: 1px solid #ddd;
        border-radius: 8px;
        margin-bottom: 15px;
        overflow: hidden;
        transition: box-shadow 0.3s ease;
    }

    .recent-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .recent-card-image {
        width: 80px; /* Reduced image size */
        height: 60px; /* Reduced image size */
        object-fit: cover;
    }

    .recent-card-content {
        padding: 10px; /* Reduced padding */
    }

    .recent-card-content h3 {
        font-size: 0.9em; /* Smaller font */
        margin: 0 0 5px;
        font-weight: 400;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .recent-card-content p {
        font-size: 0.8em; /* Smaller font */
        margin: 0;
        color: #555;
    }

    /* Overall top margin for main content */
    @media (min-width: 769px) {
        main {
            margin-top: 100px;
        }
    }

    @media (max-width: 768px) {
        main {
            margin-top: 100px;
        }

        /* Responsive design for tablets and mobile */
        .property-details-page {
            padding: 0 5%;
        }
        
        .similar-properties-section {
            padding: 0 5%; /* Matches the overall page padding on mobile */
        }

        .property-content-layout {
            flex-direction: column;
            gap: 20px;
        }

        .property-details-main,
        .property-details-sidebar {
            flex-basis: auto;
            width: 100%;
            padding: 0;
        }

        .property-details-sidebar::before {
            display: none; /* Hide the separator on mobile to save space */
        }

        .property-gallery {
            overflow-x: scroll;
            white-space: nowrap;
            padding-bottom: 15px;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }

        .property-gallery::-webkit-scrollbar {
            display: none;
        }

        .gallery-thumb {
            flex-shrink: 0;
            width: 200px;
            height: auto;
            margin-right: 10px;
        }
        
        #recently-viewed-section {
            text-align: center;
        }
        
        .recent-list {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .similar-list .similar-card {
            flex-basis: 100%; /* Full width cards on mobile */
        }
    }
    .promo-container {
    background-color: var(--logo-blue); /* Dark gray, not pure black, for a softer look */
    color: #f5f5f5; /* Off-white for a sophisticated contrast */
    padding: 60px 20px;
    text-align: center;
}

.promo-title {

    font-size: 3.5em; /* Large size for a headline */
    font-weight: 500;
    margin: 0;
    color: #fff; /* A subtle gold tone for luxury */
    letter-spacing: 2px; /* Spacing for a high-end feel */
}

.promo-description {
    font-family: 'Montserrat', sans-serif; /* A clean, modern sans-serif for readability */
    font-size: 1.1em;
    font-weight: 300;
    margin-top: 15px;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.6;
    opacity: 0.8; /* Slight transparency for a lighter touch */
}

/* For Google Font imports */
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=Montserrat:wght@300&display=swap');
</style>

<main class="property-details-page">
    <div class="promo-container">
        <h1 class="promo-title">Luxury Redefined.</h1>
        <p class="promo-description">Exceptional properties for the discerning few. Your journey to an elevated lifestyle begins here.</p>
    </div>
    <div class="container property-content-layout">
        <div class="property-details-main">
            <div class="property-header">
                <h1 class="property-title"><?php echo htmlspecialchars($property['title']); ?></h1>
                <p class="property-price"><?php echo htmlspecialchars($property['price']); ?></p>
                <p class="property-meta">
                    <strong>Type:</strong> <?php echo ucfirst($property['type']); ?> |
                    <strong>Location:</strong> <?php echo htmlspecialchars($property['address'] . ", " . $property['locality'] . ", " . $property['city'] . " - " . $property['pin']); ?>
                </p>
            </div>

            <?php if (!empty($gallery_images)) { ?>
                <div class="property-gallery">
                    <?php foreach ($gallery_images as $img) { ?>
                        <img src="admin/<?php echo htmlspecialchars($img); ?>" alt="Property Image" class="gallery-thumb">
                    <?php } ?>
                </div>
            <?php } else { ?>
                <p>No gallery images available.</p>
            <?php } ?>

            <div class="property-description">
                <h3>Description</h3>
                <p><?php echo nl2br(htmlspecialchars($property['description'])); ?></p>
            </div>

            <?php if (!empty($property['amenities'])) { ?>
                <div class="property-amenities">
                    <h3>Amenities</h3>
                    <ul>
                        <?php foreach (explode(",", $property['amenities']) as $amenity) { ?>
                            <li><?php echo htmlspecialchars(trim($amenity)); ?></li>
                        <?php } ?>
                    </ul>
                </div>
            <?php } ?>
            
            <button id="openModalBtn" class="interest-btn">I'm Interested</button>
        </div>

        <div class="property-details-sidebar">
            <div class="recently-viewed" id="recently-viewed-section" style="display: none;">
                <h2>Recently Viewed</h2>
                <div class="recent-list" id="recently-viewed-list">
                </div>
            </div>
        </div>
    </div>
</main>

<div class="similar-properties-section">
    <div class="similar-properties-header">
        <h2 class="section-title">You Might Also Like...</h2>
        <p class="section-description">Discover other properties with similar features and locations.</p>
    </div>

    <div class="similar-list">
        <?php
        if (!empty($similar_properties)) {
            foreach ($similar_properties as $similar_prop) {
                ?>
                <a href="property_details.php?ref=<?php echo htmlspecialchars($similar_prop['slug']); ?>" class="similar-card">
                    <img src="admin/<?php echo htmlspecialchars($similar_prop['thumbnail_image']); ?>" alt="Property Image" class="similar-card-image">
                    <div class="similar-card-content">
                        <h3><?php echo htmlspecialchars($similar_prop['title']); ?></h3>
                        <p><?php echo htmlspecialchars($similar_prop['price']); ?></p>
                        <p class="similar-meta"><?php echo ucfirst($similar_prop['type']); ?> in <?php echo htmlspecialchars($similar_prop['city']); ?></p>
                    </div>
                </a>
                <?php
            }
        } else {
            echo "<p>No similar properties found.</p>";
        }
        ?>
    </div>
</div>

<div id="lightbox" class="lightbox">
    <span class="lightbox-close">&times;</span>
    <span class="lightbox-prev">&#10094;</span>
    <img class="lightbox-content" id="lightbox-img">
    <span class="lightbox-next">&#10095;</span>
</div>

<div id="interestModal" class="modal">
    <div class="modal-content">
        <span class="close-btn">&times;</span>
        <h2>Send Enquiry</h2>
        <p style="font-size:14px;margin-bottom:10px">Fill the form below and we will get back to you regarding this property.</p>

        <form id="enquiryForm" method="POST" action="send_enquiry.php">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <input type="tel" name="phone" placeholder="Your Phone" required>
            <textarea name="message" rows="4" placeholder="Message" required>
I am interested in this property: <?php echo htmlspecialchars($property['title']); ?>
            </textarea>

            <input type="hidden" name="ref" value="<?php echo $property['slug']; ?>">
            <input type="hidden" name="property_title" value="<?php echo htmlspecialchars($property['title']); ?>">
            <input type="hidden" name="property_price" value="<?php echo htmlspecialchars($property['price']); ?>">
            <input type="hidden" name="property_address" value="<?php echo htmlspecialchars($property['address'] . ', ' . $property['locality'] . ', ' . $property['city'] . ' - ' . $property['pin']); ?>">
            <input type="hidden" name="property_image" value="<?php echo htmlspecialchars($gallery_images[0] ?? ''); ?>">

            <div class="g-recaptcha" data-sitekey="6LcTcLwrAAAAAIomKnzjH3DJEzrQHlBuLlG1yEkv" style="margin-bottom:15px;"></div>

            <button type="submit">Send Enquiry</button>
        </form>

        <div id="enquirySuccess" style="display:none; color:green; margin-top:15px; font-weight:bold;">Your enquiry has been sent successfully!</div>
    </div>
</div>

<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<script>
    // Lightbox
    document.addEventListener("DOMContentLoaded", () => {
        const thumbs = document.querySelectorAll(".gallery-thumb");
        const lightbox = document.getElementById("lightbox");
        const lightboxImg = document.getElementById("lightbox-img");
        const closeBtn = document.querySelector(".lightbox-close");
        const prevBtn = document.querySelector(".lightbox-prev");
        const nextBtn = document.querySelector(".lightbox-next");

        let currentIndex = 0;
        const images = Array.from(thumbs).map(img => img.src);

        function showImage(index) {
            currentIndex = index;
            lightboxImg.src = images[currentIndex];
            lightbox.style.display = "flex";
        }

        thumbs.forEach((img, index) => img.addEventListener("click", () => showImage(index)));
        closeBtn.addEventListener("click", () => lightbox.style.display = "none");
        prevBtn.addEventListener("click", e => {
            e.stopPropagation();
            currentIndex = (currentIndex - 1 + images.length) % images.length;
            lightboxImg.src = images[currentIndex];
        });
        nextBtn.addEventListener("click", e => {
            e.stopPropagation();
            currentIndex = (currentIndex + 1) % images.length;
            lightboxImg.src = images[currentIndex];
        });
        lightbox.addEventListener("click", e => {
            if (e.target === lightbox) lightbox.style.display = "none";
        });
        document.addEventListener("keydown", e => {
            if (lightbox.style.display === "flex") {
                if (e.key === "ArrowLeft") prevBtn.click();
                if (e.key === "ArrowRight") nextBtn.click();
                if (e.key === "Escape") closeBtn.click();
            }
        });
    });

    // Modal
    const modal = document.getElementById("interestModal");
    const openModalBtn = document.getElementById("openModalBtn");
    const closeModalBtn = document.querySelector(".close-btn");

    openModalBtn.addEventListener("click", () => {
        modal.classList.add("show");
    });
    closeModalBtn.addEventListener("click", () => {
        modal.classList.remove("show");
    });
    window.addEventListener("click", e => {
        if (e.target === modal) modal.classList.remove("show");
    });

    // Client-side captcha validation
    document.getElementById("enquiryForm").addEventListener("submit", function(e) {
        const response = grecaptcha.getResponse();
        if (response.length === 0) {
            alert("Please verify that you are not a robot.");
            e.preventDefault();
            return false;
        }
    });

    // Recently Viewed Logic
    document.addEventListener("DOMContentLoaded", () => {
        const currentProperty = {
            slug: "<?php echo htmlspecialchars($property['slug']); ?>",
            title: "<?php echo htmlspecialchars($property['title']); ?>",
            thumbnail: "<?php echo htmlspecialchars($property['thumbnail_image']); ?>",
            type: "<?php echo htmlspecialchars($property['type']); ?>",
            price: "<?php echo htmlspecialchars($property['price']); ?>"
        };

        let recentList = JSON.parse(localStorage.getItem('recentlyViewed')) || [];
        
        // Remove the current property if it's already in the list
        recentList = recentList.filter(p => p.slug !== currentProperty.slug);

        // Add the current property to the front of the list
        recentList.unshift(currentProperty);

        // Keep only the last 5 properties viewed
        recentList = recentList.slice(0, 5);

        // Save the updated list back to localStorage
        localStorage.setItem('recentlyViewed', JSON.stringify(recentList));

        // Display the list of properties
        const recentlyViewedContainer = document.getElementById('recently-viewed-section');
        const recentlyViewedList = document.getElementById('recently-viewed-list');

        // Only show the section if there are properties to display
        if (recentList.length > 1) { 
            recentlyViewedContainer.style.display = 'block';
            recentlyViewedList.innerHTML = '';

            recentList.slice(1).forEach(prop => {
                const card = document.createElement('a');
                card.href = `property_details.php?ref=${encodeURIComponent(prop.slug)}`;
                card.classList.add('recent-card');

                const image = document.createElement('img');
                image.src = `admin/${prop.thumbnail}`;
                image.alt = prop.title;
                image.classList.add('recent-card-image');
                card.appendChild(image);

                const content = document.createElement('div');
                content.classList.add('recent-card-content');
                
                const truncatedTitle = prop.title.length > 25 ? prop.title.substring(0, 25) + '...' : prop.title;
                const title = document.createElement('h3');
                title.textContent = truncatedTitle;
                content.appendChild(title);
                
                const details = document.createElement('p');
                details.innerHTML = `${prop.type} | ${prop.price}`;
                content.appendChild(details);
                
                card.appendChild(content);

                recentlyViewedList.appendChild(card);
            });
        }
    });
</script>
<div class="help-section">
    <h2 class="help-title">Ready to Take the Next Step?</h2>
    <p class="help-text">Our dedicated team is here to answer any questions you have about this property. We’re ready to help you find your dream home.</p>
    <a href="#" class="help-btn">Contact Us Now</a>
</div>
<?php include 'footer.php'; ?>