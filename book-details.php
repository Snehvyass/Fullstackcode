<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Point to Twig library
require_once 'vendor/autoload.php';

// Set up Twig environment
$loader = new \Twig\Loader\FilesystemLoader('.');
$twig = new \Twig\Environment($loader);

// Connect to database
include("db.php");

// Get book id from URL
$id = $_GET['id'];

// Run SQL query
$sql = "SELECT * FROM books WHERE book_id = {$id}";
$rst = mysqli_query($mysqli, $sql);
$book = mysqli_fetch_assoc($rst);

// Render Twig template
echo $twig->render('book-details.html', array('book' => $book));
?>