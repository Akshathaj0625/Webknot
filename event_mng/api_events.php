<?php

require 'db_connection.php';

header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
       
        $sql = "SELECT id, name FROM events"; 
        $result = $conn->query($sql);
        $events = [];
        while ($row = $result->fetch_assoc()) {
            $events[] = $row;
        }
        echo json_encode($events);
        break;

    default:
        echo json_encode(["error" => "Invalid request"]);
        break;
}

$conn->close();
?>
