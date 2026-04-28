<?php
$conn = new mysqli("localhost", "root", "Gadmin@123", "nestify");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>