<?php
include 'db_connection.php';

$sql = "SELECT * FROM events";
$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . $conn->error);
}

$events = [];
while ($row = $result->fetch_assoc()) {
    $events[] = $row;
}

header('Content-Type: application/json');
echo json_encode($events);
?>
