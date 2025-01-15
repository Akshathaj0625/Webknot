<?php

require 'db_connection.php';

header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $sql = "SELECT * FROM events";
        $result = $conn->query($sql);
        $events = [];
        while ($row = $result->fetch_assoc()) {
            $events[] = $row;
        }
        echo json_encode($events);
        break;

    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        $sql = "INSERT INTO events (name, description, location, date) VALUES 
               ('{$data['name']}', '{$data['description']}', '{$data['location']}', '{$data['date']}')";
        echo json_encode(["message" => $conn->query($sql) ? "Event added" : $conn->error]);
        break;

    case 'PUT':
        $data = json_decode(file_get_contents('php://input'), true);
        $sql = "UPDATE events SET name='{$data['name']}', description='{$data['description']}',
               location='{$data['location']}', date='{$data['date']}' WHERE id={$data['id']}";
        echo json_encode(["message" => $conn->query($sql) ? "Event updated" : $conn->error]);
        break;

    case 'DELETE':
        $data = json_decode(file_get_contents('php://input'), true);
        $sql = "DELETE FROM events WHERE id={$data['id']}";
        echo json_encode(["message" => $conn->query($sql) ? "Event deleted" : $conn->error]);
        break;

    default:
        echo json_encode(["error" => "Invalid request"]);
}

$conn->close();
?>
