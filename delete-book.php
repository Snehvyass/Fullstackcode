<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<?php

include("db.php");

$id = $_GET['id'];

$sql = "DELETE FROM books WHERE book_id = {$id}";

mysqli_query($mysqli, $sql);

header("Location: list-books.php");
exit;

?>