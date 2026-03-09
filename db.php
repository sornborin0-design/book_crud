<?php

$host = "sql310.infinityfree.com";
$username = "if0_41344353";
$password = "badmeow2211";
$dbname = "if0_41344353_book_db";

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>