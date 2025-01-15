<?php 
// Include the database connection file
include 'db_connection.php';  // Ensure the path to db_connection.php is correct

// Initialize error messages
$errorMessage = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and collect form data
    $username = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']);
    $confirmPassword = $conn->real_escape_string($_POST['confirmPassword']);

    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = "Please enter a valid email address!";
    } elseif ($password !== $confirmPassword) {
        $errorMessage = "Passwords do not match!";
    } elseif (strlen($password) < 8) {
        $errorMessage = "Password must be at least 8 characters long!";
    } else {
        // Skip password hashing and store the plain text password directly
        $plainPassword = $password;  // This is your original password

        // Prepare an SQL query to check if email already exists
        $emailCheckQuery = "SELECT id FROM Signup WHERE email = ?";
        $stmt = $conn->prepare($emailCheckQuery);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        
        // Check if the email already exists in the database
        if ($stmt->num_rows > 0) {
            $errorMessage = "Error: This email is already registered!";
        } else {
            // Insert the user data into the database (without password hashing)
            $sql = "INSERT INTO Signup (username, email, password) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $username, $email, $plainPassword);  // Use plainPassword here

            if ($stmt->execute()) {
                $errorMessage = "Signup successful! Please go to the login page";
            } else {
                $errorMessage = "Error: " . $stmt->error;
            }
        }
        // Close the statement
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('image8.jpg') no-repeat center center/cover;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 100%;
        }

        h2 {
            margin-bottom: 20px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
        }

        input {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .wrap {
            display: flex;
            justify-content: flex-start;
            align-items: center;
        }

        .show-password {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            margin-top: 5px;
            width: 90%;
        }

        .show-password input {
            margin-right: 5px; 
            width: 15px; 
            height: 15px;
        }

        .show-password label {
            font-weight: normal;
            margin-left: 5px;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #5cb85c;
            border: none;
            color: white;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #4cae4c;
        }

        #message {
            margin-top: 20px;
            text-align: center;
        }

        .error {
            color: red;
            font-size: 0.9em;
        }

        .message {
            text-align: center;
            margin-top: 20px;
            font-weight: bold;
        }

        .home-button,
        .login-link {
            text-align: center;
            margin-top: 15px;
        }

        .home-button a,
        .login-link a {
            text-decoration: none;
            color: #007bff;
        }

        .home-button a:hover,
        .login-link a:hover {
            text-decoration: underline;
        }

        .password-hint {
            font-size: 0.9em;
            color: #666;
            margin-top: 5px;
        }

    </style>
</head>
<body>

    <div class="container">
        <h2>Signup Form</h2>

        <?php if ($errorMessage != ""): ?>
            <p id="message" class="error"><?php echo $errorMessage; ?></p>
        <?php endif; ?>

        <form id="signupForm" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Enter your username" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your emial" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="password" value="" required autocomplete="new-password">
                <div class="show-password">
                    <input type="checkbox" id="showPassword" onclick="togglePasswordVisibility('password')">
                    <label for="showPassword">Show Password</label>
                </div>
                
                <div class="password-hint">
                    Password must be at least 8 characters long, include at least one uppercase letter, one lowercase letter, one number, and one special character.
                </div>
            </div>

            <div class="form-group">
                <label for="confirmPassword">Confirm Password</label>
                <input type="password" id="confirmPassword" name="confirmPassword" placeholder="re-enter the password" required>
                <div class="show-password">
                    <input type="checkbox" id="showConfirmPassword" onclick="togglePasswordVisibility('confirmPassword')">
                    <label for="showConfirmPassword">Show Confirm Password</label>
                </div>
                
                <div class="password-hint">
                    Re-enter the same password as above to confirm.
                </div>
            </div>

            <button type="submit">Signup</button>
            
        </form>

        <p id="message" class="message"></p>

        <div class="home-button">
            <a href="index.php">Go to Home</a>
        </div>

        <div class="login-link">
            <p>Already have an account? <a href="login.html">Login here</a></p>
        </div>
    </div>

    <script>
        function togglePasswordVisibility(id) {
            let passwordInput = document.getElementById(id);
            let checkbox = document.getElementById(`show${id.charAt(0).toUpperCase() + id.slice(1)}`);
            passwordInput.type = checkbox.checked ? 'text' : 'password';
        }
    </script>

</body>
</html>
