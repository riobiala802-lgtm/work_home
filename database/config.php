<?php
$host = "localhost";      // MySQL host
$user = "root";           // MySQL username
$pass = "";               // MySQL password
$dbname = "fatigue_system";

// Create connection
$conn = mysqli_connect($host, $user, $pass, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Optional: set character set to UTF-8
mysqli_set_charset($conn, "utf8");
?>
