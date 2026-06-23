<?php 
include '../db.php'; 
include 'header.php'; 
include 'sidebar.php'; 

// --- Paging & Sorting Variables ---
$limit = 10; // Number of records per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;
$sort_by = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'date_listed';
$sort_order = isset($_GET['sort_order']) ? $_GET['sort_order'] : 'DESC';
$search_term = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// --- Build the SQL Query ---
$sql_where = "";
if (!empty($search_term)) {
    $sql_where = " WHERE title LIKE '%$search_term%' OR city LIKE '%$search_term%' OR locality LIKE '%$search_term%'";
}

$sql_order = " ORDER BY $sort_by $sort_order";

$sql = "SELECT * FROM properties" . $sql_where . $sql_order . " LIMIT $start, $limit";
$result = mysqli_query($conn, $sql);

// --- Get Total Records for Pagination ---
$sql_count = "SELECT COUNT(slug) AS slug FROM properties" . $sql_where;
$result_count = mysqli_query($conn, $sql_count);
$row_count = mysqli_fetch_assoc($result_count);
$total_records = $row_count['slug'];
$total_pages = ceil($total_records / $limit);
?>

<div class="main">
    <h1>Manage Properties</h1>
    
    <div class="controls-container">
        <a href="property_details.php" class="btn btn-primary">Add New Property</a>
        
        <form action="properties.php" method="GET" class="search-form">
            <input type="text" name="search" placeholder="Search properties..." value="<?= htmlspecialchars($search_term) ?>">
            <button type="submit" class="btn"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>

        <form action="properties.php" method="GET" class="sort-form">
            <label for="sort_by">Sort by:</label>
            <select name="sort_by" id="sort_by" onchange="this.form.submit()">
                <option value="date_listed" <?= ($sort_by == 'date_listed') ? 'selected' : '' ?>>Date Listed</option>
                <option value="title" <?= ($sort_by == 'title') ? 'selected' : '' ?>>Title</option>
                <option value="city" <?= ($sort_by == 'city') ? 'selected' : '' ?>>City</option>
                <option value="locality" <?= ($sort_by == 'locality') ? 'selected' : '' ?>>Locality</option>
            </select>
            <select name="sort_order" onchange="this.form.submit()">
                <option value="DESC" <?= ($sort_order == 'DESC') ? 'selected' : '' ?>>Descending</option>
                <option value="ASC" <?= ($sort_order == 'ASC') ? 'selected' : '' ?>>Ascending</option>
            </select>
            <input type="hidden" name="search" value="<?= htmlspecialchars($search_term) ?>">
        </form>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Ref</th>
                    <th>Tumbnail</th>
                    <th>Type</th>
                    <th>Title</th>
                    <th>City</th>
                    <th>Locality</th>
                    <th>Bed rooms</th>
                    <th>Bath rooms</th>
                    <th>Area</th>
                    <th>Price</th>
                    <th>Status</th>
                    
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($row['slug']) ?></td>
                            <td>
                                <img style="width:100px" src="<?= htmlspecialchars($row['thumbnail_image']) ?>" alt="<?= htmlspecialchars($row['title']) ?>" class="property-thumbnail">
                            </td>
                            <td><?= htmlspecialchars(ucfirst($row['status'])) ?></td>
                            <td><?= htmlspecialchars($row['title']) ?></td>
                            <td><?= htmlspecialchars($row['city']) ?></td>
                            <td><?= htmlspecialchars($row['locality']) ?></td>
                            <td><?= htmlspecialchars($row['bedrooms']) ?></td>
                            <td><?= htmlspecialchars($row['bathrooms']) ?></td>
                            <td><?= htmlspecialchars($row['plot_area']) ?></td>
                            <td><?= htmlspecialchars($row['price']) ?></td>
                            
                            <td class="actions">
                                <a href="property_details.php?ref=<?= htmlspecialchars($row['slug']) ?>" class="btn btn-edit"><i class="fa-solid fa-pen-to-square"></i></a>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='6'>No properties found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <div class="pagination">
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="properties.php?page=<?= $i ?>&search=<?= urlencode($search_term) ?>&sort_by=<?= $sort_by ?>&sort_order=<?= $sort_order ?>" class="<?= ($i == $page) ? 'active' : '' ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>