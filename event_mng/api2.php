<?php 
include 'db_connection.php';

$request_method = $_SERVER['REQUEST_METHOD'];

switch ($request_method) {
    case 'POST':
        $input = json_decode(file_get_contents("php://input"), true);

        if ($input) {
            
            if (isset($input['event_id'], $input['task_name'], $input['status'])) {
                $event_id = $input['event_id'];
                $task_name = $input['task_name'];
                $status = $input['status'];

                $stmt = $conn->prepare("INSERT INTO Tasks (event_id, task_name, status) VALUES (?, ?, ?)");
                $stmt->bind_param("iss", $event_id, $task_name, $status);

                if ($stmt->execute()) {
                    echo json_encode(["success" => true, "message" => "Task created successfully"]);
                } else {
                    echo json_encode(["success" => false, "message" => "Failed to create task", "error" => $stmt->error]);
                }
                $stmt->close();
            }
            
            elseif (isset($input['task_id'], $input['status'])) {
                $task_id = $input['task_id'];
                $status = $input['status'];

                $check_stmt = $conn->prepare("SELECT * FROM Tasks WHERE task_id = ?");
                $check_stmt->bind_param("i", $task_id);
                $check_stmt->execute();
                $result = $check_stmt->get_result();

                if ($result->num_rows > 0) {
                    
                    $stmt = $conn->prepare("UPDATE Tasks SET status = ? WHERE task_id = ?");
                    $stmt->bind_param("si", $status, $task_id);

                    if ($stmt->execute()) {
                        echo json_encode(["success" => true, "message" => "Task status updated successfully"]);
                    } else {
                        echo json_encode(["success" => false, "message" => "Failed to update task", "error" => $stmt->error]);
                    }
                    $stmt->close();
                } else {
                    echo json_encode(["success" => false, "message" => "Task ID does not exist"]);
                }
                $check_stmt->close();
            } else {
                echo json_encode(["success" => false, "message" => "Invalid input"]);
            }
        } else {
            echo json_encode(["success" => false, "message" => "No data provided"]);
        }
        break;

    case 'GET':
        if (isset($_GET['event_id'])) {
            $event_id = $_GET['event_id'];
            $stmt = $conn->prepare("SELECT * FROM Tasks WHERE event_id = ?");
            $stmt->bind_param("i", $event_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $tasks = $result->fetch_all(MYSQLI_ASSOC);

            foreach ($tasks as &$task) {
                $task['id'] = $task['task_id'];
            }

            echo json_encode($tasks);
            $stmt->close();
        } else {
            echo json_encode(["success" => false, "message" => "Event ID is required"]);
        }
        break;

    default:
        echo json_encode(["success" => false, "message" => "Endpoint not found"]);
}
?>