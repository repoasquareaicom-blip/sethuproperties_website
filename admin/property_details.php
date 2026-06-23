<?php
include '../db.php';
include 'header.php';
include 'sidebar.php';

$property = null;
$gallery_images = [];
$page_title = "Add New Property";
$error_message = null; // Initialize error message variable

// Check if we are editing an existing property
if (isset($_GET['ref'])) {
    $slug = mysqli_real_escape_string($conn, $_GET['ref']);
    $page_title = "Edit Property";
    
    // Fetch property details
    $sql = "SELECT * FROM properties WHERE slug = '$slug'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        $property = mysqli_fetch_assoc($result);
        
        // Fetch gallery images for the property
        $gallery_sql = "SELECT * FROM property_gallery WHERE slug = '$slug'";
        $gallery_result = mysqli_query($conn, $gallery_sql);
        while ($image = mysqli_fetch_assoc($gallery_result)) {
            $gallery_images[] = $image;
        }
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and validate input
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $locality = mysqli_real_escape_string($conn, $_POST['locality']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $pin = mysqli_real_escape_string($conn, $_POST['pin']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $bedrooms = mysqli_real_escape_string($conn, $_POST['bedrooms']);
    $bathrooms = mysqli_real_escape_string($conn, $_POST['bathrooms']);
    $built_area = mysqli_real_escape_string($conn, $_POST['built_area']);
    $plot_area = mysqli_real_escape_string($conn, $_POST['plot_area']);
    $property_age = mysqli_real_escape_string($conn, $_POST['property_age']);
    $amenities = mysqli_real_escape_string($conn, $_POST['amenities']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $publish_state = mysqli_real_escape_string($conn, $_POST['publish_state']);
    $sales_status = mysqli_real_escape_string($conn, $_POST['sales_status']);

    // Determine the slug for the operation
    $slug = isset($_POST['slug']) ? mysqli_real_escape_string($conn, $_POST['slug']) : uniqid();
    
    // Check if we're updating or inserting
    if (isset($_POST['slug'])) { // Update existing property
        $sql = "UPDATE properties SET title=?, city=?, locality=?, address=?, pin=?, type=?, status=?, price=?, bedrooms=?, bathrooms=?, built_area=?, plot_area=?, property_age=?, amenities=?, description=?, publish_state=?, sales_status=?, modified_on=NOW() WHERE slug=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssssssssssssssssss", $title, $city, $locality, $address, $pin, $type, $status, $price, $bedrooms, $bathrooms, $built_area, $plot_area, $property_age, $amenities, $description, $publish_state, $sales_status, $slug);
    } else { // Insert new property
        $sql = "INSERT INTO properties (title, city, locality, address, pin, type, status, price, bedrooms, bathrooms, built_area, plot_area, property_age, amenities, description, slug, publish_state, sales_status, created_on, modified_on) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssssssssssssssssss", $title, $city, $locality, $address, $pin, $type, $status, $price, $bedrooms, $bathrooms, $built_area, $plot_area, $property_age, $amenities, $description, $slug, $publish_state, $sales_status);
    }

    if (mysqli_stmt_execute($stmt)) {
        // Handle thumbnail upload
        if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0 && !empty($_FILES['thumbnail']['name'])) {
            $upload_dir = 'uploads/';
            $file_name = $slug . '_thumbnail.' . pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION);
            $target_file = $upload_dir . $file_name;
            if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], $target_file)) {
                $update_thumbnail_sql = "UPDATE properties SET thumbnail_image=?, modified_on=NOW() WHERE slug=?";
                $update_stmt = mysqli_prepare($conn, $update_thumbnail_sql);
                mysqli_stmt_bind_param($update_stmt, "ss", $target_file, $slug);
                mysqli_stmt_execute($update_stmt);
            } else {
                $error_message = "Failed to upload thumbnail image. Please check directory permissions.";
            }
        }

        // Handle multiple gallery image uploads
        if (isset($_FILES['gallery_images']) && !empty($_FILES['gallery_images']['name'][0])) {
            $upload_dir = 'uploads/gallery/';
            foreach ($_FILES['gallery_images']['tmp_name'] as $key => $tmp_name) {
                if ($_FILES['gallery_images']['error'][$key] == 0) {
                    $file_name = uniqid() . '_' . $_FILES['gallery_images']['name'][$key];
                    $target_file = $upload_dir . $file_name;
                    if (move_uploaded_file($tmp_name, $target_file)) {
                        $imagerefid =  uniqid();
                        $insert_image_sql = "INSERT INTO property_gallery (id,slug, image_path) VALUES (?, ?, ?)";
                        $insert_stmt = mysqli_prepare($conn, $insert_image_sql);
                        mysqli_stmt_bind_param($insert_stmt, "sss",$imagerefid, $slug, $target_file);
                        mysqli_stmt_execute($insert_stmt);
                    } else {
                        $error_message = "Failed to upload one or more gallery images. Please check directory permissions.";
                        break; // Stop loop on first error
                    }
                }
            }
        }
        
        // Redirect only if no fatal errors occurred
        if ($error_message === null) {
            header("Location: properties.php?success=saved");
            exit;
        }

    } else {
        $error_message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .gallery-item {
            position: relative;
        }
        .delete-gallery-image {
            position: absolute;
            top: 0.25rem;
            right: 0.25rem;
            background-color: #ef4444;
            color: white;
            border-radius: 9999px;
            height: 1.5rem;
            width: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.875rem;
            font-weight: 700;
            opacity: 0.75;
            transition-property: opacity;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 150ms;
        }
        .delete-gallery-image:hover {
            opacity: 1;
        }
        .image-preview {
            width: 100%;
            height: 8rem;
            object-fit: cover;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        .modal {
            position: fixed;
            inset: 0;
            z-index: 50;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(17, 24, 39, 0.5);
            transition-property: opacity;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 300ms;
        }
        .modal.hidden {
            display: none;
        }
        .modal-content {
            background-color: white;
            padding: 1.5rem;
            border-radius: 0.5rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            max-width: 24rem;
            width: 100%;
        }
        .modal-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 0.5rem;
            margin-top: 1rem;
        }
    </style>
</head>
<body>
    <div class="main">
        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center md:text-left"><?= $page_title ?></h1>
        
        <?php if (isset($error_message)): ?>
            <div class="alert bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert"><?= $error_message ?></div>
        <?php endif; ?>
    
        <form action="property_details.php" method="POST" enctype="multipart/form-data">
            <?php if ($property): ?>
                <input type="hidden" name="slug" value="<?= htmlspecialchars($property['slug']) ?>">
            <?php endif; ?>
    
            <div class="form-grid">
                <!-- Property Information Section -->
                <div class="form-column">
                    <div class="form-section">
                        <h2 class="text-xl font-semibold text-gray-700 mb-4">Property Information</h2>
                        
                        <div class="form-group">
                            <label for="title">Title</label>
                            <input type="text" name="title" id="title" value="<?= htmlspecialchars($property['title'] ?? '') ?>" required>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group flex-1">
                                <label for="city">City</label>
                                <input type="text" name="city" id="city" value="<?= htmlspecialchars($property['city'] ?? '') ?>" required>
                            </div>
                            <div class="form-group flex-1">
                                <label for="locality">Locality</label>
                                <input type="text" name="locality" id="locality" value="<?= htmlspecialchars($property['locality'] ?? '') ?>" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group flex-1">
                                <label for="address">Address</label>
                                <textarea name="address" id="address" rows="2" required><?= htmlspecialchars($property['address'] ?? '') ?></textarea>
                            </div>
                            <div class="form-group flex-1">
                                <label for="pin">PIN Code</label>
                                <input type="text" name="pin" id="pin" value="<?= htmlspecialchars($property['pin'] ?? '') ?>">
                            </div>
                        </div>
                        
                        <div class="form-group flex-1">
                            <label for="description">Description</label>
                            <textarea name="description" id="description" rows="3" required><?= htmlspecialchars($property['description'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
    
                <!-- Specifications Section -->
                <div class="form-column">
                    <div class="form-section">
                        <h2 class="text-xl font-semibold text-gray-700 mb-4">Specifications</h2>
                        
                        <div class="form-row">
                            <div class="form-group flex-1">
                                <label for="type">Property Type</label>
                                <select name="type" id="type" required>
                                    <option value="villa" <?= (($property['type'] ?? '') === 'villa') ? 'selected' : '' ?>>Villa</option>
                                    <option value="apartment" <?= (($property['type'] ?? '') === 'apartment') ? 'selected' : '' ?>>Apartment</option>
                                    <option value="flat" <?= (($property['type'] ?? '') === 'flat') ? 'selected' : '' ?>>Flat</option>
                                    <option value="plot" <?= (($property['type'] ?? '') === 'plot') ? 'selected' : '' ?>>Plot</option>
                                    <option value="commercial" <?= (($property['type'] ?? '') === 'commercial') ? 'selected' : '' ?>>Commercial</option>
                                </select>
                            </div>
                            <div class="form-group flex-1">
                                <label for="status">Mode</label>
                                <select name="status" id="status" required>
                                    <option value="buy" <?= (($property['status'] ?? '') === 'buy') ? 'selected' : '' ?>>Buy</option>
                                    <option value="rent" <?= (($property['status'] ?? '') === 'rent') ? 'selected' : '' ?>>Rent</option>
                                    <option value="lease" <?= (($property['status'] ?? '') === 'lease') ? 'selected' : '' ?>>Lease</option>
                                </select>
                            </div>
                            <div class="form-group flex-1">
                                <label for="price">Price</label>
                                <input type="text" name="price" id="price" value="<?= htmlspecialchars($property['price'] ?? '') ?>" required>
                            </div>
                        </div>
    
                        <div class="form-row">
                            <div class="form-group flex-1">
                                <label for="bedrooms">Bedrooms</label>
                                <input type="number" name="bedrooms" id="bedrooms" value="<?= htmlspecialchars($property['bedrooms'] ?? '') ?>">
                            </div>
                            <div class="form-group flex-1">
                                <label for="bathrooms">Bathrooms</label>
                                <input type="number" name="bathrooms" id="bathrooms" value="<?= htmlspecialchars($property['bathrooms'] ?? '') ?>">
                            </div>
                            <div class="form-group flex-1">
                                <label for="built_area">Built-up Area (sqft)</label>
                                <input type="number" name="built_area" id="built_area" value="<?= htmlspecialchars($property['built_area'] ?? '') ?>">
                            </div>
                            <div class="form-group flex-1">
                                <label for="plot_area">Plot Area (sqft)</label>
                                <input type="number" name="plot_area" id="plot_area" value="<?= htmlspecialchars($property['plot_area'] ?? '') ?>">
                            </div>
                            <div class="form-group flex-1">
                                <label for="property_age">Property Age (years)</label>
                                <input type="number" name="property_age" id="property_age" value="<?= htmlspecialchars($property['property_age'] ?? '') ?>">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="amenities">Amenities</label>
                            <textarea name="amenities" id="amenities" rows="3"><?= htmlspecialchars($property['amenities'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Images Section -->
            <div class="form-section">
                <h2 class="text-xl font-semibold text-gray-700 mb-4">Images</h2>
                
                <div class="form-row">
                    <div class="form-group flex-1">
                        <label for="thumbnail">Thumbnail Image</label>
                        <input type="file" name="thumbnail" id="thumbnail">
                        <div id="thumbnail-preview-container" class="mt-2">
                            <?php if ($property && $property['thumbnail_image']): ?>
                                <img src="<?= htmlspecialchars($property['thumbnail_image']) ?>" alt="Current Thumbnail" class="image-preview" id="thumbnail-preview">
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="form-group flex-1">
                        <label for="gallery_images">Gallery Images</label>
                        <input type="file" name="gallery_images[]" id="gallery_images" multiple>
                        <div id="gallery-preview-container" class="image-preview-container mt-2">
                            <?php if (!empty($gallery_images)): ?>
                                <?php foreach ($gallery_images as $image): ?>
                                    <div class="gallery-item">
                                        <img src="<?= htmlspecialchars($image['image_path']) ?>" alt="Gallery Image" class="image-preview">
                                        <a href="#" class="delete-gallery-image" data-image-id="<?= htmlspecialchars($image['id']) ?>" data-image-url="delete_gallery_image.php?id=<?= htmlspecialchars($image['id']) ?>">X</a>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status and Actions Section -->
            <div class="form-section flex flex-col md:flex-row items-center justify-between">
                <div class="flex-1 w-full md:w-auto flex flex-row gap-4 items-end">
                    <div class="form-group w-48">
                        <label for="publish_state">Publish State</label>
                        <select name="publish_state" id="publish_state" required>
                            <option value="1" <?= (($property['publish_state'] ?? '') === '1') ? 'selected' : '' ?>>Published</option>
                            <option value="0" <?= (($property['publish_state'] ?? '') === '0') ? 'selected' : '' ?>>Unpublished</option>
                        </select>
                    </div>
                    <div class="form-group w-48">
                        <label for="sales_status">Sales Status</label>
                        <select name="sales_status" id="sales_status" required>
                            <option value="0" <?= (($property['sales_status'] ?? '') === '0') ? 'selected' : '' ?>>Open</option>
                            <option value="1" <?= (($property['sales_status'] ?? '') === '1') ? 'selected' : '' ?>>Closed</option>
                        </select>
                    </div>
                </div>
                 <div class="w-full md:w-auto flex justify-end gap-4 mt-4 md:mt-0">
                    <button type="submit" class="px-4 py-2.5 rounded-full font-medium transition-colors flex items-center justify-center bg-blue-600 text-white hover:bg-blue-700">Save Property</button>
                    <a href="properties.php" class="px-4 py-2.5 rounded-full font-medium transition-colors flex items-center justify-center bg-gray-200 text-gray-700 hover:bg-gray-300">Cancel</a>
                </div>
            </div>
        </form>
    </div>

   <!-- The Confirmation Modal HTML -->
    <div id="confirmModal" class="modal hidden">
        <div class="modal-content">
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Confirm Deletion</h3>
            <p class="text-sm text-gray-600">Are you sure you want to delete this gallery image? This action cannot be undone.</p>
            <div class="modal-buttons">
                <button id="cancelDeleteBtn" class="px-4 py-2.5 rounded-full font-medium transition-colors flex items-center justify-center bg-gray-200 text-gray-700 hover:bg-gray-300">Cancel</button>
                <button id="confirmDeleteBtn" class="px-4 py-2.5 rounded-full font-medium transition-colors flex items-center justify-center bg-blue-600 text-white hover:bg-blue-700">Delete</button>
            </div>
        </div>
    </div>
    
    <script>
          document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('thumbnail').addEventListener('change', function(e) {
                const previewContainer = document.getElementById('thumbnail-preview-container');
                previewContainer.innerHTML = '';
                if (this.files && this.files[0]) {
                    const file = this.files[0];
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        const img = document.createElement('img');
                        img.src = event.target.result;
                        img.alt = 'Thumbnail Preview';
                        img.classList.add('image-preview');
                        previewContainer.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                }
            });
        
            document.getElementById('gallery_images').addEventListener('change', function(e) {
                const previewContainer = document.getElementById('gallery-preview-container');
                
                // Clear only the newly added images, keep the existing ones
                // A more robust solution would manage previews better.
                const existingItems = Array.from(previewContainer.getElementsByClassName('gallery-item'));
                const newPreviews = Array.from(previewContainer.getElementsByClassName('new-preview'));
                newPreviews.forEach(item => item.remove());

                const files = this.files;
                if (files) {
                    for (let i = 0; i < files.length; i++) {
                        const file = files[i];
                        if (file.type.startsWith('image/')) {
                            const reader = new FileReader();
                            reader.onload = function(event) {
                                const item = document.createElement('div');
                                item.classList.add('gallery-item', 'new-preview');
                                const img = document.createElement('img');
                                img.src = event.target.result;
                                img.alt = 'Gallery Preview';
                                img.classList.add('image-preview');
                                item.appendChild(img);
                                
                                // Create a delete button for the new preview
                                const deleteBtn = document.createElement('a');
                                deleteBtn.textContent = 'X';
                                deleteBtn.classList.add('delete-gallery-image');
                                deleteBtn.addEventListener('click', function() {
                                    // For a new image, simply remove the preview
                                    item.remove();
                                    // You may need to manage the files array as well
                                });
                                item.appendChild(deleteBtn);

                                previewContainer.appendChild(item);
                            };
                            reader.readAsDataURL(file);
                        }
                    }
                }
            });

            // Modal for delete confirmation
            const modal = document.getElementById('confirmModal');
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            const cancelBtn = document.getElementById('cancelDeleteBtn');
            let currentDeleteUrl = '';

            // Check if modal elements exist before adding listeners
            if (modal && confirmBtn && cancelBtn) {
                document.querySelectorAll('.delete-gallery-image').forEach(button => {
                    button.addEventListener('click', function(event) {
                        event.preventDefault();
                        currentDeleteUrl = this.getAttribute('data-image-url');
                        modal.classList.remove('hidden');
                    });
                });

                confirmBtn.addEventListener('click', function() {
                    window.location.href = currentDeleteUrl;
                });

                cancelBtn.addEventListener('click', function() {
                    modal.classList.add('hidden');
                });
            } else {
                console.error("Confirmation modal elements not found in the DOM.");
            }
        });
        
    </script>
</body>
</html>
