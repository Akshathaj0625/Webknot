<?php
include 'db_connection.php';

$attendeeId = $_POST['attendeeId'];
$eventId = $_POST['eventId'];

if (!empty($attendeeId) && !empty($eventId)) {
    $sql = "INSERT INTO event_attendees (attendee_id, event_id) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $attendeeId, $eventId);
    
    if ($stmt->execute()) {
        echo "Attendee assigned to event successfully!";
    } else {
        echo "Error assigning attendee: " . $conn->error;
    }
    
    $stmt->close();
} else {
    echo "Invalid input. Please select both an attendee and an event.";
}
?>
