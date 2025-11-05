<?php
include 'connection.php';

if (!isset($_GET['id'])) {
    header("Location: view_books.php");
    exit();
}

$id = intval($_GET['id']);
$delete = mysqli_query($con, "DELETE FROM books WHERE id='$id'");
header("Location: view_book.php");
exit();
