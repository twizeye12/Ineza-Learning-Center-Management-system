<?php
// Start the session
session_start();

// Include the database configuration file
require_once '../config/db_config.php';

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get form data and sanitize it
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['login_error'] = "Invalid email format";
        header("location: ../login.html");
        exit;
    }
    
    try {
        // Prepare a select statement
        $sql = "SELECT id, first_name, last_name, email, password FROM students WHERE email = :email";
        
        $stmt = $pdo->prepare($sql);
        
        // Bind parameters
        $stmt->bindParam(':email', $email);
        
        // Execute the statement
        $stmt->execute();
        
        // Check if user exists
        if ($stmt->rowCount() == 1) {
            // Fetch result
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Verify password
            if (password_verify($password, $row['password'])) {
                // Password is correct, start a new session
                session_regenerate_id();
                
                // Store data in session variables
                $_SESSION['loggedin'] = true;
                $_SESSION['id'] = $row['id'];
                $_SESSION['first_name'] = $row['first_name'];
                $_SESSION['last_name'] = $row['last_name'];
                $_SESSION['email'] = $row['email'];
                
                // Redirect user to dashboard
                header("location: ../dashboard.php");
            } else {
                // Password is not valid
                $_SESSION['login_error'] = "Invalid email or password";
                header("location: ../login.html");
            }
        } else {
            // User does not exist
            $_SESSION['login_error'] = "Invalid email or password";
            header("location: ../login.html");
        }
    } catch(PDOException $e) {
        $_SESSION['login_error'] = "Login failed: " . $e->getMessage();
        header("location: ../login.html");
    }
    
    // Close connection
    unset($pdo);
} else {
    // Not a POST request, redirect to login page
    header("location: ../login.html");
}
?>