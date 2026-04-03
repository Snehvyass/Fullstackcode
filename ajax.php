<?php

// Connect to database and run SQL query
include("db.php");

// Is a keyword provided in the URL?
if(isset($_GET['search']))
    $sql = "SELECT * FROM books WHERE book_title LIKE '%{$_GET['search']}%' ORDER BY book_title";
else
    $sql = "SELECT * FROM books ORDER BY book_title";

// Fetch all records, convert to JSON and return
$results = $mysqli->query($sql)->fetch_all(MYSQLI_ASSOC);
print(json_encode($results));

?>