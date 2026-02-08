<?php
include 'config.php';

echo "<h2>Users Table Structure</h2>";

// Describe the table
$query = "DESCRIBE users";
$result = mysqli_query($conn, $query);

echo "<table border='1'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $row['Field'] . "</td>";
    echo "<td>" . $row['Type'] . "</td>";
    echo "<td>" . $row['Null'] . "</td>";
    echo "<td>" . $row['Key'] . "</td>";
    echo "<td>" . ($row['Default'] ? $row['Default'] : 'NULL') . "</td>";
    echo "<td>" . $row['Extra'] . "</td>";
    echo "</tr>";
}
echo "</table>";

echo "<br><h3>Sample Query to Check if Role Column Exists:</h3>";
$check_query = "SELECT id, username, role FROM users LIMIT 1";
$check_result = mysqli_query($conn, $check_query);

if ($check_result) {
    echo "<p style='color: green;'><b>Role column exists!</b></p>";
    
    // Show all users with their roles
    echo "<h3>All Users and Their Roles:</h3>";
    $all_users = mysqli_query($conn, "SELECT id, username, role FROM users");
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Username</th><th>Role</th></tr>";
    while ($user = mysqli_fetch_assoc($all_users)) {
        $role_display = empty($user['role']) ? '<b style="color:red;">EMPTY - Need to Update!</b>' : $user['role'];
        echo "<tr><td>" . $user['id'] . "</td><td>" . $user['username'] . "</td><td>" . $role_display . "</td></tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: red;'><b>Error: " . mysqli_error($conn) . "</b></p>";
}

echo "<br><p><a href='index.php'>Register New User</a> | <a href='login.php'>Login</a></p>";
?>