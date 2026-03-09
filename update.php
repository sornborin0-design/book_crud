<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['book_id'];
    $title = $_POST['title'];
    $isbn = $_POST['isbn'];
    $category = $_POST['category'];
    $pages = $_POST['page_number'];
    $price = $_POST['unit_price'];

    $sql = "UPDATE tbbooks SET 
            title='$title', 
            isbn='$isbn', 
            category='$category', 
            page_number='$pages', 
            unit_price='$price' 
            WHERE book_id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php"); 
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>
