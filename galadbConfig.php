<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "alumni_db"; // Change this if your database name is different

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
