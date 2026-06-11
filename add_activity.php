<?php
include './database/config.php';

$category = $_POST['category'];
$duration = $_POST['duration'];
$date = $_POST['activity_date'];

$conn->query("INSERT INTO activities (category, duration, activity_date)
              VALUES ('$category', '$duration', '$date')");

header("Location: dashboard.php");
?>