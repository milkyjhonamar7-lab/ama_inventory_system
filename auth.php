<?php
session_start();
include 'config.php';

// LOGIC CONDITIONS

// Check if coming from login form
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['username']) && isset($_POST['password'])) {
    
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    
    // Query to check user
    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $query);
    
    // Condition 1: Check if user exists
    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        // Condition 2: Verify password
        if (password_verify($password, $user['password'])) {
            
            // Condition 3: Store user data in session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            
            // Update last access date
            $update_query = "UPDATE users SET date_access = CURDATE() WHERE id = " . $user['id'];
            mysqli_query($conn, $update_query);
            
            // Redirect to dashboard
            header('Location: dashboard.php');
            exit();
            
        } else {
            // Password incorrect - redirect back to login
            $_SESSION['error'] = 'Invalid password!';
            header('Location: login.php');
            exit();
        }
        
    } else {
        // User not found - redirect back to login
        $_SESSION['error'] = 'Account not found! Please register first.';
        header('Location: login.php');
        exit();
    }
    
} else {
    // No POST data - redirect to login
    $_SESSION['error'] = 'Please login first!';
    header('Location: login.php');
    exit();
}
?>
