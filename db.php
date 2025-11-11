<?php
// Database connection parameters
$servername = "localhost"; // Change this to your database server name if it's not localhost
$username = "b77111tr_yanimal"; // Change this to your database username
$password = "21d05d2022@"; // Change this to your database password
$database = "b77111tr_yanimal"; // Change this to your database name

// Create connection
$conn = mysqli_connect($servername, $username, $password,$database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>