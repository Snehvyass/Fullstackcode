<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<?php

include("db.php");

$book_id        = $_POST['book_id'];
$book_title     = $_POST['book_title'];
$author         = $_POST['author'];
$description    = $_POST['description'];
$genre          = $_POST['genre'];
$published_year = $_POST['published_year'];
$rating         = $_POST['rating'];

$sql = "UPDATE books SET
        book_title = '{$book_title}',
        author = '{$author}',
        description = '{$description}',
        genre = '{$genre}',
        published_year = '{$published_year}',
        rating = '{$rating}'
        WHERE book_id = {$book_id}";

mysqli_query($mysqli, $sql);

header("Location: list-books.php");
exit;

?>