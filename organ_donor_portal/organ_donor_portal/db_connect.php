<?php
// Scratch-coded MySQL connection using mysqli (no framework / no ORM).
$host = "localhost";
$username = "root";
$password = "";
$database = "organ_donor_db";

$conn = mysqli_connect($host, $username, $password, $database);
if (!$conn) {
    die("Database connection failed. Please check db_connect.php and MySQL settings.");
}
mysqli_set_charset($conn, "utf8mb4");
?>