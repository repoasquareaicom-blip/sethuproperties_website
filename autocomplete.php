<?php
include 'db.php';

$term = trim($_GET['term'] ?? '');
$city = trim($_GET['city'] ?? '');
$suggestions = [];

if ($term !== '') {
    if ($city !== '') {
        $stmt = $conn->prepare("
            SELECT locality, COUNT(*) as property_count
            FROM properties
            WHERE city = ? AND (locality LIKE ? OR title LIKE ?)
            GROUP BY locality
            ORDER BY property_count DESC
            LIMIT 10
        ");
        $like = "%$term%";
        $stmt->bind_param("sss", $city, $like, $like);
    } else {
        $stmt = $conn->prepare("
            SELECT locality, COUNT(*) as property_count
            FROM properties
            WHERE locality LIKE ? OR city LIKE ? OR title LIKE ?
            GROUP BY locality
            ORDER BY property_count DESC
            LIMIT 10
        ");
        $like = "%$term%";
        $stmt->bind_param("sss", $like, $like, $like);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $count = (int)$row['property_count'];
        $label = $count === 1 ? "property" : "properties"; // singular/plural
        $suggestions[] = [
            "label" => $row['locality'] . " ($count $label)", // displayed in dropdown
            "value" => $row['locality']                        // actual value for search
        ];
    }
}

echo json_encode($suggestions);
