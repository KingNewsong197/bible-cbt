<?php
session_start();

// Database connection
$conn = new mysqli(
  "localhost",    // Server
  "root",         // MySQL username (default in XAMPP)
  "",             // MySQL password (default empty in XAMPP)
  "bible_cbt"     // Database name we just created
);

if ($conn->connect_error) {
  die("Database connection failed: " . $conn->connect_error);
}
?>
