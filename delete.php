<?php

include 'db.php';

$id = $_GET['id'];

$sql = "UPDATE tbbooks SET is_deleted = 1 WHERE book_id = $id";

$conn->query($sql);

header("Location:index.php");

?>