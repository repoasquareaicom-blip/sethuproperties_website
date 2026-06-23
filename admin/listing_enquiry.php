<?php
include '../db.php';
include 'header.php';
include 'sidebar.php';

// --- Paging & Sorting Variables ---
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;
$sort_by = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'created_at';
$sort_order = isset($_GET['sort_order']) ? $_GET['sort_order'] : 'DESC';
$search_term = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// --- Build the SQL Query ---
$sql_where = "";
if (!empty($search_term)) {
    $sql_where = " WHERE owner_name LIKE '%$search_term%' OR owner_email LIKE '%$search_term%' OR property_city LIKE '%$search_term%'";
}

$sql_order = " ORDER BY $sort_by $sort_order";

$sql = "SELECT * FROM owner_listings" . $sql_where . $sql_order . " LIMIT $start, $limit";
$result = mysqli_query($conn, $sql);

// --- Get Total Records for Pagination ---
$sql_count = "SELECT COUNT(id) AS total FROM owner_listings" . $sql_where;
$result_count = mysqli_query($conn, $sql_count);
$row_count = mysqli_fetch_assoc($result_count);
$total_records = $row_count['total'];
$total_pages = ceil($total_records / $limit);
?>

<div class="main">
    <h1>Owner Listings</h1>
    
    <div class="controls-container">
        <form action="listing_property.php" method="GET" class="search-form">
            <input type="text" name="search" placeholder="Search owner listings..." value="<?= htmlspecialchars($search_term) ?>">
            <button type="submit" class="btn"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>

        <form action="listing_property.php" method="GET" class="sort-form">
            <label for="sort_by">Sort by:</label>
            <select name="sort_by" id="sort_by" onchange="this.form.submit()">
                <option value="created_at" <?= ($sort_by == 'created_at') ? 'selected' : '' ?>>Date Listed</option>
                <option value="owner_name" <?= ($sort_by == 'owner_name') ? 'selected' : '' ?>>Owner Name</option>
                <option value="property_city" <?= ($sort_by == 'property_city') ? 'selected' : '' ?>>Property City</option>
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
                    <th>ID</th>
                    <th>Owner Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>City</th>
                    <th>Bedrooms</th>
                    <th>Bathrooms</th>
                    <th>Area</th>
                    <th>Comments</th>
                    <th>Date</th>
                    <!-- <th>Actions</th> -->
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['owner_name']) ?></td>
                            <td><?= htmlspecialchars($row['owner_email']) ?></td>
                            <td><?= htmlspecialchars($row['owner_phone']) ?></td>
                            <td><?= htmlspecialchars($row['property_address']) ?></td>
                            <td><?= htmlspecialchars($row['property_city']) ?></td>
                            <td><?= htmlspecialchars($row['property_bedrooms']) ?></td>
                            <td><?= htmlspecialchars($row['property_bathrooms']) ?></td>
                            <td><?= htmlspecialchars($row['property_area']) ?></td>
                            <td><?= htmlspecialchars($row['comments']) ?></td>
                            <td><?= htmlspecialchars($row['created_at']) ?></td>
                            <!-- <td class="actions">
                                <a href="view_listing.php?id=<?= htmlspecialchars($row['id']) ?>" class="btn btn-view"><i class="fa-solid fa-eye"></i></a>
                            </td> -->
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='12'>No owner listings found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <div class="pagination">
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="listing_property.php?page=<?= $i ?>&search=<?= urlencode($search_term) ?>&sort_by=<?= $sort_by ?>&sort_order=<?= $sort_order ?>" class="<?= ($i == $page) ? 'active' : '' ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>