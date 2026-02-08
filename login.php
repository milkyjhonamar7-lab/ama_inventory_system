<?php
session_start();
?>

<html>
<head>
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>
    
    <?php
    if (isset($_SESSION['error'])) {
        echo '<table border="2" style="border-color: red; background-color: #ffe6e6; padding: 10px;">';
        echo '<tr><td><b style="color: red;">' . $_SESSION['error'] . '</b></td></tr>';
        echo '</table><br>';
        unset($_SESSION['error']);
    }
    ?>
    
    <form method="POST" action="auth.php">
        <table>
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
                    <input type="submit" value="Login">
                </td>
            </tr>
        </table>
    </form>
    
    <p>Don't have an account? <a href="index.php">Register here</a></p>
</body>
</html>
