<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "auto_parts_db";

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Optional success message
echo "Connected successfully";

?>