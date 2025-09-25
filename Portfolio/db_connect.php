<?php
$servername = "localhost";
$username = "root";
$password = ""; // set your MySQL password here
$dbname = "db_portfolio";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
