<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include("db.php");
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>List of all my books</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1>List of all my books</h1>
  <div>
    <span class="me-3">Welcome, <?php echo $_SESSION['username']; ?>!</span>
    <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
  </div>
</div>

<a href="add-book-form.php" class="btn btn-success mb-3">Add a book</a>
<a href="search-books.php" class="btn btn-info mb-3">Advanced Search</a>
<a href="index.php" class="btn btn-secondary mb-3">Ajax Search</a>

<form action="search-books.php" method="get" class="mb-3">
  <input type="text" name="title" placeholder="Quick search by title..." class="form-control w-25 d-inline">
  <input type="submit" value="Go!" class="btn btn-primary">
</form>

<?php

$sql = "SELECT * FROM books ORDER BY book_title";
$results = mysqli_query($mysqli, $sql);

?>

<table class="table table-striped">
  <tr>
    <th>Title</th>
    <th>Author</th>
    <th>Genre</th>
    <th>Year</th>
    <th>Rating</th>
    <th>Actions</th>
  </tr>
<?php while($a_row = mysqli_fetch_assoc($results)): ?>
  <tr>
    <td>
      <a href="book-details.php?id=<?php echo $a_row['book_id']; ?>">
        <?php echo $a_row['book_title']; ?>
      </a>
    </td>
    <td><?php echo $a_row['author']; ?></td>
    <td><?php echo $a_row['genre']; ?></td>
    <td><?php echo $a_row['published_year']; ?></td>
    <td><?php echo $a_row['rating']; ?></td>
    <td>
      <a href="book-details.php?id=<?php echo $a_row['book_id']; ?>" class="btn btn-sm btn-info">View</a>
      <a href="edit-book.php?id=<?php echo $a_row['book_id']; ?>" class="btn btn-sm btn-warning">Edit</a>
      <a href="delete-book.php?id=<?php echo $a_row['book_id']; ?>"
         class="btn btn-sm btn-danger"
         onclick="return confirm('Delete this book?')">Delete</a>
    </td>
  </tr>
<?php endwhile; ?>
</table>

</div>
</body>
</html>