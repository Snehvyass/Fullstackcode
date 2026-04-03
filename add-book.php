<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<?php

include("db.php");

$book_title     = $_POST['book_title'];
$author         = $_POST['author'];
$description    = $_POST['description'];
$genre          = $_POST['genre'];
$published_year = $_POST['published_year'];
$rating         = $_POST['rating'];

$sql = "INSERT INTO books (book_title, author, description, genre, published_year, rating)
        VALUES ('{$book_title}', '{$author}', '{$description}', '{$genre}', '{$published_year}', '{$rating}')";

mysqli_query($mysqli, $sql);

header("Location: list-books.php");
exit;

?>