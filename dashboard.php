<?php
session_start();
include 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$username = $_SESSION['username'];
$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'Not set';

// Get total users count for admin
$total_users = 0;
if ($role == 'admin') {
    $count_query = "SELECT COUNT(*) as total FROM users";
    $count_result = mysqli_query($conn, $count_query);
    $count_data = mysqli_fetch_assoc($count_result);
    $total_users = $count_data['total'];
}
?>

<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h2>Dashboard</h2>
    
    <table border="1">
        <tr>
            <td><a href="#dashboard">Dashboard</a></td>
            <td><a href="#categories">Categories</a></td>
            <td><a href="#products">Products</a></td>
            <?php if ($role == 'admin'): ?>
            <td><a href="admin.php">Manage Users</a></td>
            <?php endif; ?>
            <td><a href="logout.php">Logout</a></td>
        </tr>
    </table>
    
    <br><br>
    
    <?php if ($role == 'admin'): ?>
        <h3>Welcome Admin</h3>
        <p>You have full access to the system.</p>
        <p><b>Total Registered Users:</b> <?php echo $total_users; ?></p>
        <p><a href="admin.php">Click here to manage users</a></p>
    <?php else: ?>
        <h3>Welcome Encoder</h3>
        <p>You have encoder access to the system.</p>
    <?php endif; ?>
    
    <br>
    
    <p><b>Logged in as:</b> <?php echo $username; ?></p>
    <p><b>Role:</b> <?php echo ucfirst($role); ?></p>
    
</body>
</html>