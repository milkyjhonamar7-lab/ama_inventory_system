<?php
$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "ama_inventory_db";

$conn = mysqli_connect($servername, $username_db, $password_db, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
