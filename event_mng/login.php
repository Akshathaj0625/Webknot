<?php
session_start();

include('db_connection.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    
    $stmt = $conn->prepare("SELECT * FROM Signup WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $user, $pass); 

    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        
        $_SESSION['username'] = $user;
        header("Location: events.html");
        exit();
    } else {
       
        echo "<script>alert('Invalid username or password');</script>";
    }

    $stmt->close();
}

$conn->close();
?>
