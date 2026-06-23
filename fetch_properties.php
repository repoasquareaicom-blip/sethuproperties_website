<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');
include 'db.php'; // Your DB connection

$type = strtolower(trim($_GET['type'] ?? ''));
$city = trim($_GET['city'] ?? '');
$keyword = trim($_GET['keyword'] ?? '');

// Map type to property status
$status_map = ['buy'=>'buy','rent'=>'rent','lease'=>'lease'];
$status = $status_map[$type] ?? '';

$sql = "SELECT p.slug, p.title, p.city, p.locality, p.type, p.status, p.price, p.bedrooms, p.bathrooms, p.built_area, p.plot_area, p.thumbnail_image, p.agent_name, p.agent_contact 
        FROM properties p
        WHERE 1=1";

// Parameters array for prepared statement
$params = [];
$types = "";

// Add filters
if($status !== '') {
    $sql .= " AND p.status = ?";
    $params[] = $status;
    $types .= "s";
}
if($city !== '') {
    $sql .= " AND p.city = ?";
    $params[] = $city;
    $types .= "s";
}
if($keyword !== '') {
    $sql .= " AND (p.title LIKE ? OR p.locality LIKE ?)";
    $like = "%$keyword%";
    $params[] = $like;
    $params[] = $like;
    $types .= "ss";
}

$sql .= " ORDER BY p.date_listed DESC";

// Log the query and parameters
$log_entry = date('Y-m-d H:i:s') . " - SQL Template: " . $sql . " - Params: " . json_encode($params) . "\n";
file_put_contents("query_log.txt", $log_entry, FILE_APPEND);

// Prepare statement
$stmt = $conn->prepare($sql);
if(!$stmt){
    echo json_encode(["error" => $conn->error, "sql" => $sql]);
    exit;
}

// Bind params if any
if(count($params) > 0){
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

$properties = [];
while($row = $result->fetch_assoc()){
    // Handle thumbnail fallback
    if(empty($row['thumbnail_image'])){
        $pid = (int)$row['slug'];
        $g_stmt = $conn->prepare("SELECT image_path FROM property_gallery WHERE slug = ? LIMIT 1");
        $g_stmt->bind_param("s", $pid);
        $g_stmt->execute();
        $g_result = $g_stmt->get_result();
        if($g_row = $g_result->fetch_assoc()){
            $row['thumbnail_image'] = $g_row['image_path'];
        } else {
            $row['thumbnail_image'] = 'assets/images/no-image.png';
        }
        $g_stmt->close();
    }
    $properties[] = $row;
}

echo json_encode($properties);
