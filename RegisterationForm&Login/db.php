<?php
$conn = new mysqli("localhost", "root", "", "register_info");

if ($conn->connect_error) {
    die("Database Connection Has Failed. The Errors Seems To Be: " . $conn->connect_error);
}
?>