<?php
$conn = new mysqli("localhost", "root", "", "online_classes");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}
?>
