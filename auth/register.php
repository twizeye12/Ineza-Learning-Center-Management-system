<?php
// Start the session
session_start();

// Include the database configuration file
require_once '../config/db_config.php';

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get form data and sanitize it
    $firstName = filter_var($_POST['first_name'], FILTER_SANITIZE_STRING);
    $lastName = filter_var($_POST['last_name'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $gender = $_POST['gender'];
    $dob = $_POST['date_of_birth'];
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['registration_error'] = "Invalid email format";
        header("location: ../index.html");
        exit;
    }
    
    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    try {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM students WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $_SESSION['registration_error'] = "Email is already registered";
            header("location: ../index.html");
            exit;
        }
        
        // Prepare an insert statement
        $sql = "INSERT INTO students (first_name, last_name, email, password, gender, date_of_birth) 
                VALUES (:first_name, :last_name, :email, :password, :gender, :date_of_birth)";
        
        $stmt = $pdo->prepare($sql);
        
        // Bind parameters
        $stmt->bindParam(':first_name', $firstName);
        $stmt->bindParam(':last_name', $lastName);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':gender', $gender);
        $stmt->bindParam(':date_of_birth', $dob);
        
        // Execute the statement
        $stmt->execute();
        
        // Set success message and redirect to login page
        $_SESSION['registration_success'] = "Registration successful. Please login.";
        header("location: ../login.html");
        
    } catch(PDOException $e) {
        $_SESSION['registration_error'] = "Registration failed: " . $e->getMessage();
        header("location: ../index.html");
    }
    
    // Close connection
    unset($pdo);
} else {
    // Not a POST request, redirect to registration page
    header("location: ../index.html");
}
?>