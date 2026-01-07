<?php
$conn = new mysqli("localhost", "root", "", "eproject");

if ($conn->connect_error) {
    die("DB connection failed: " . $conn->connect_error);
}
session_start();
?>
