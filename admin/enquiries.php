<?php
include '../db.php';
include 'header.php'; // Include the header file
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
    $sql_where = " WHERE e.name LIKE '%$search_term%' OR e.email LIKE '%$search_term%' OR e.phone LIKE '%$search_term%'";
}

$sql_order = " ORDER BY $sort_by $sort_order";

$sql = "SELECT e.*, p.title AS property_title 
        FROM property_enquiries e
        JOIN properties p 
        ON p.slug COLLATE utf8mb4_unicode_ci = e.property_slug COLLATE utf8mb4_unicode_ci"
        . $sql_where . $sql_order . " LIMIT $start, $limit";
$result = mysqli_query($conn, $sql);

// --- Get Total Records for Pagination ---
$sql_count = "SELECT COUNT(e.id) AS total FROM property_enquiries e" . $sql_where;

$result_count = mysqli_query($conn, $sql_count);
$row_count = mysqli_fetch_assoc($result_count);
$total_records = $row_count['total'];
$total_pages = ceil($total_records / $limit);
?>

<div class="main">
    <h1>Property Enquiries</h1>
    
    <div class="controls-container">
        <form action="enquiries.php" method="GET" class="search-form">
            <input type="text" name="search" placeholder="Search enquiries..." value="<?= htmlspecialchars($search_term) ?>">
            <button type="submit" class="btn"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>

        <form action="enquiries.php" method="GET" class="sort-form">
            <label for="sort_by">Sort by:</label>
            <select name="sort_by" id="sort_by" onchange="this.form.submit()">
                <option value="created_at" <?= ($sort_by == 'created_at') ? 'selected' : '' ?>>Date Received</option>
                <option value="name" <?= ($sort_by == 'name') ? 'selected' : '' ?>>Name</option>
                <option value="property_title" <?= ($sort_by == 'property_title') ? 'selected' : '' ?>>Property</option>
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
                    <th>Property</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Message</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><a href="../property_details.php?ref=<?= htmlspecialchars($row['property_slug']) ?>" target="_blank"><?= htmlspecialchars($row['property_title']) ?></a></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['phone']) ?></td>
                            <td><?= htmlspecialchars($row['message']) ?></td>
                            <td><?= htmlspecialchars($row['created_at']) ?></td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='7'>No enquiries found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <div class="pagination">
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="enquiries.php?page=<?= $i ?>&search=<?= urlencode($search_term) ?>&sort_by=<?= $sort_by ?>&sort_order=<?= $sort_order ?>" class="<?= ($i == $page) ? 'active' : '' ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>