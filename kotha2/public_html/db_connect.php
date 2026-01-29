<?php
// /public_html/db_connect.php

$servername = "localhost";
$username = "root";      // Default XAMPP/WAMP user
$password = "";          // Default XAMPP/WAMP password (leave empty)
$dbname = "blume_ctf";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>