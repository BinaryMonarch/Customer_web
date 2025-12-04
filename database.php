<?php
$serverName = "localhost";
$username = "root";
$password = "";
$dbName = "customer_db";

$conn = new mysqli($serverName, $username, $password, $dbName);
if ($conn->connect_error) {
    die("database error" . $conn->connect_error);
}
