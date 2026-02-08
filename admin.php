<?php
session_start();
include 'config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SESSION['role'] != 'admin') {
    echo "<h2>Access Denied</h2>";
    echo "<p>Only administrators can access this page.</p>";
    echo "<p><a href='dashboard.php'>Go back to Dashboard</a></p>";
    exit();
}

$message = '';

// Check for success message
if (isset($_SESSION['delete_success'])) {
    $message = '<table border="2" style="border-color: green; background-color: #e6ffe6; padding: 10px;">';
    $message .= '<tr><td><b style="color: green;">' . $_SESSION['delete_success'] . '</b></td></tr>';
    $message .= '</table><br>';
    unset($_SESSION['delete_success']);
}

// Check for error message
if (isset($_SESSION['delete_error'])) {
    $message = '<table border="2" style="border-color: red; background-color: #ffe6e6; padding: 10px;">';
    $message .= '<tr><td><b style="color: red;">' . $_SESSION['delete_error'] . '</b></td></tr>';
    $message .= '</table><br>';
    unset($_SESSION['delete_error']);
}

// Handle delete request (keeping old method as backup)
if (isset($_GET['delete_id'])) {
    $delete_id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    
    // Prevent admin from deleting themselves
    if ($delete_id == $_SESSION['user_id']) {
        $message = '<p style="color: red;"><b>Error: You cannot delete your own account!</b></p>';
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
                $message = '<p style="color: green;"><b>Success: Account "' . $username . '" has been deleted!</b></p>';
            } else {
                $message = '<p style="color: red;"><b>Error: Failed to delete account - ' . mysqli_error($conn) . '</b></p>';
            }
        } else {
            $message = '<p style="color: red;"><b>Error: User not found!</b></p>';
        }
    }
}

// Get all users
$query = "SELECT id, username, firstname, lastname, role, date_access FROM users ORDER BY id ASC";
$result = mysqli_query($conn, $query);
?>

<html>
<head>
    <title>Manage Users</title>
</head>
<body>
    <h2>Manage Users (Admin Only)</h2>
    
    <p><a href="dashboard.php">Back to Dashboard</a></p>
    
    <?php echo $message; ?>
    
    <h3>All Registered Users:</h3>
    
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Role</th>
            <th>Last Access</th>
            <th>Action</th>
        </tr>
        
        <?php while ($user = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $user['id']; ?></td>
            <td><?php echo $user['username']; ?></td>
            <td><?php echo $user['firstname'] ? $user['firstname'] : 'N/A'; ?></td>
            <td><?php echo $user['lastname'] ? $user['lastname'] : 'N/A'; ?></td>
            <td><?php echo $user['role']; ?></td>
            <td><?php echo $user['date_access']; ?></td>
            <td>
                <?php if ($user['id'] == $_SESSION['user_id']): ?>
                    <b>(Current User)</b>
                <?php else: ?>
                    <a href="delete.php?id=<?php echo $user['id']; ?>" 
                        onclick="return confirm('Are you sure you want to delete user: <?php echo $user['username']; ?>?');">
                        Delete
                    </a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <br>
    <p><b>Total Users:</b> <?php echo mysqli_num_rows($result); ?></p>
    
</body>
</html>