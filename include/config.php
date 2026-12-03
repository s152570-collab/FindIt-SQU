<?php

// config.php is the file that contains the database connection
// Every page that needs to connect to the database will include this file
//========================================================

// Database connection variables
$serverName = "localhost";
$userName = "root";
$password = "";
$dbName = "findit";

// Create DB connection variables
$conn = mysqli_connect($serverName, $userName, $password, $dbName);

//check the connection
// if the connection failed
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

?>