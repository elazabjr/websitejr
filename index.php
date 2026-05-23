<?php
$conn = new mysqli("localhost", "root", "", "alt_store");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start();
?>