<?php
require 'db_connection.php';

header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    $attendeeId = isset($data['attendeeId']) ? (int)$data['attendeeId'] : null;
    $eventId = isset($data['eventId']) ? (int)$data['eventId'] : null;

    if (!$attendeeId || !$eventId) {
        echo json_encode(["error" => "Attendee ID and Event ID are required"]);
        exit;
    }

    $sql = "INSERT INTO event_attendees (attendee_id, event_id) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $attendeeId, $eventId);

    if ($stmt->execute()) {
        echo json_encode(["message" => "Event assigned to attendee successfully."]);
    } else {
        echo json_encode(["error" => "Failed to assign event"]);
    }
}
?>
