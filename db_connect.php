<?php
$conn = new mysqli('localhost', 'root', '', 'flavorhaven');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
?>