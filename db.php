<?php
// Database connection settings.
$host = "localhost";
$dbname = "ca236_login";
$dbuser = "root";
$dbpass = ""; // Change this if your MySQL account has a password.

$conn = new mysqli($host, $dbuser, $dbpass, $dbname);

if ($conn->connect_error) {
    die("Database connection failed.");
}

$conn->set_charset("utf8mb4");
?>
