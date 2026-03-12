<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    
    // Validate input
    $errors = [];
    
    if (strlen($username) < 3 || strlen($username) > 50) {
        $errors[] = "Username must be between 3 and 50 characters";
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters";
    }
    
    if (!empty($errors)) {
        echo "<script>
            alert('" . implode("\\n", $errors) . "');
            window.location.href = 'login.html';
        </script>";
        exit();
    }
    
    // Check if email already exists
    $check_stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check_stmt->bind_param("s", $email);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        echo "<script>
            alert('Email already registered! Please login.');
            window.location.href = 'login.html';
        </script>";
        exit();
    }
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert new user
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $hashed_password);
    
    if ($stmt->execute()) {
        echo "<script>
            alert('Registration successful! Please login.');
            window.location.href = 'login.html';
        </script>";
    } else {
        echo "<script>
            alert('Registration failed: " . $stmt->error . "');
            window.location.href = 'login.html';
        </script>";
    }
    
    $stmt->close();
    $check_stmt->close();
    $conn->close();
} else {
    header("Location: login.html");
    exit();
}
?>