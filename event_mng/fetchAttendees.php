<?php
include 'db_connection.php';

$sql = "SELECT * FROM attendees";
$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . $conn->error);
}

$attendees = [];
while ($row = $result->fetch_assoc()) {
    $attendees[] = $row;
}

header('Content-Type: application/json');
echo json_encode($attendees);
?>
