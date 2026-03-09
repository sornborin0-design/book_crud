<?php

include 'db.php';

$title = $_POST['title'];
$isbn = $_POST['isbn'];
$category = $_POST['category'];
$page_number = $_POST['page_number'];
$unit_price = $_POST['unit_price'];

$sql = "INSERT INTO tbbooks (title,isbn,category,page_number,unit_price)
VALUES ('$title','$isbn','$category','$page_number','$unit_price')";

$conn->query($sql);

header("Location:index.php");

?>