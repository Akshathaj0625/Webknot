<?php 

require 'db_connection.php';

header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['type']) && $_GET['type'] == 'events') {
            $sql = "SELECT id, name FROM events";  
            $result = $conn->query($sql);
            $events = [];
            while ($row = $result->fetch_assoc()) {
                $events[] = $row;
            }
            echo json_encode($events);
        } else {
            $sql = "SELECT * FROM attendees";  
            $result = $conn->query($sql);
            $attendees = [];
            while ($row = $result->fetch_assoc()) {
                $attendees[] = $row;
            }
            echo json_encode($attendees);
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);

        $name = isset($data['name']) ? $data['name'] : '';
        $email = isset($data['email']) ? $data['email'] : '';

        if (empty($name) || empty($email)) {
            echo json_encode(["error" => "Please provide all required fields."]);
            break;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(["error" => "Invalid email format."]);
            break;
        }

        $sql = $conn->prepare("INSERT INTO attendees (name, email) VALUES (?, ?)");
        $sql->bind_param("ss", $name, $email);

        if ($sql->execute()) {
            echo json_encode(["message" => "Attendee added successfully."]);
        } else {
            echo json_encode(["error" => "Database query failed", "sql_error" => $conn->error]);
        }
        break;

    case 'DELETE':
        
        $data = json_decode(file_get_contents('php://input'), true);

        if (!isset($data['id']) || empty($data['id'])) {
            echo json_encode(["error" => "ID is required to delete an attendee."]);
            break;
        }

        $id = (int)$data['id'];  

        if ($id <= 0) {
            echo json_encode(["error" => "Invalid ID provided."]);
            break;
        }

        $sql = "DELETE FROM attendees WHERE id = $id";
        if ($conn->query($sql)) {
            echo json_encode(["message" => "Attendee deleted successfully."]);
        } else {
            echo json_encode(["error" => "Error deleting attendee.", "sql_error" => $conn->error]);
        }
        break;

    default:
        echo json_encode(["error" => "Invalid request"]);
}

$conn->close();
?>
