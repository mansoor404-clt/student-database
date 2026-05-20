<?php
// db_connect.php
// Centralized database connection file using MySQLi (procedural style)

$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = ""; // Update if your MySQL password is set
$DB_NAME = "student_management";

// Create connection
$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

// Check connection
if (!$conn) {
  die("Database connection failed: " . mysqli_connect_error());
}
?>
