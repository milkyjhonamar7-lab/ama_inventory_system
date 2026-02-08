<?php
session_start();
include 'config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
    $lastname = mysqli_real_escape_string($conn, $_POST['lastname']);
    $birthdate = mysqli_real_escape_string($conn, $_POST['birthdate']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    // Check if username already exists
    $check_query = "SELECT * FROM users WHERE username = '$username'";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        $message = 'Username already exists!';
    } else {
        // protect password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert new user
        $insert_query = "INSERT INTO users (username, password, firstname, lastname, birthdate, role, date_access) 
                        VALUES ('$username', '$hashed_password', '$firstname', '$lastname', '$birthdate', '$role', CURDATE())";
        
        if (mysqli_query($conn, $insert_query)) {
            $message = 'Registration successful! You can now login.';
        } else {
            $message = 'Registration failed: ' . mysqli_error($conn);
        }
    }
}
?>

<html>
<head>
    <title>Register</title>
</head>
<body>
    <h2>Register</h2>
    
    <?php if ($message != ''): ?>
        <p><b><?php echo $message; ?></b></p>
    <?php endif; ?>
    
    <form method="POST" action="index.php">
        <table>
            <tr>
                <td>Firstname:</td>
                <td><input type="text" name="firstname" required></td>
            </tr>
            <tr>
                <td>Lastname:</td>
                <td><input type="text" name="lastname" required></td>
            </tr>
            <tr>
                <td>Birthdate:</td>
                <td><input type="date" name="birthdate" required></td>
            </tr>
            <tr>
                <td>Role:</td>
                <td>
                    <select name="role" required>
                        <option value="">Select Role</option>
                        <option value="encoder">Encoder</option>
                        <option value="admin">Admin</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Username:</td>
                <td><input type="text" name="username" required></td>
            </tr>
            <tr>
                <td>Password:</td>
                <td><input type="password" name="password" required></td>
            </tr>
            <tr>
                <td colspan="2">
                    <input type="submit" value="Register">
                </td>
            </tr>
        </table>
    </form>
    
    <p>Already have an account? <a href="login.php">Login here</a></p>
</body>
</html>