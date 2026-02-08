<?php
session_start();
include 'config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit();
}

if (isset($_GET['id'])) {
    $delete_id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Prevent admin from deleting themselves
    if ($delete_id == $_SESSION['user_id']) {
        $_SESSION['delete_error'] = 'You cannot delete your own account!';
    } else {
        // Get username before deleting
        $get_user = "SELECT username FROM users WHERE id = '$delete_id'";
        $user_result = mysqli_query($conn, $get_user);
        $user_data = mysqli_fetch_assoc($user_result);
        
        if ($user_data) {
            $username = $user_data['username'];
            
            // Delete the user
            $delete_query = "DELETE FROM users WHERE id = '$delete_id'";
            
            if (mysqli_query($conn, $delete_query)) {
                $_SESSION['delete_success'] = 'Account "' . $username . '" has been deleted successfully!';
            } else {
                $_SESSION['delete_error'] = 'Failed to delete account: ' . mysqli_error($conn);
            }
        } else {
            $_SESSION['delete_error'] = 'User not found!';
        }
    }
} else {
    $_SESSION['delete_error'] = 'No user ID provided!';
}

// Redirect back to admin page
header('Location: admin.php');
exit();
?>