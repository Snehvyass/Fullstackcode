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
<title>Advanced Search</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">

<h1>Advanced Book Search</h1>
<p class="text-muted">Search using one or more criteria at the same time.</p>

<form method="get" action="search-books.php" class="row g-3 mb-4">
  <div class="col-md-3">
    <label class="form-label">Title contains</label>
    <input type="text" name="title" class="form-control"
           value="<?php echo isset($_GET['title']) ? $_GET['title'] : ''; ?>">
  </div>
  <div class="col-md-3">
    <label class="form-label">Author contains</label>
    <input type="text" name="author" class="form-control"
           value="<?php echo isset($_GET['author']) ? $_GET['author'] : ''; ?>">
  </div>
  <div class="col-md-2">
    <label class="form-label">Genre</label>
    <select name="genre" class="form-select">
      <option value="">Any</option>
      <option>Classic</option>
      <option>Fantasy</option>
      <option>Sci-Fi</option>
      <option>Mystery</option>
      <option>Thriller</option>
      <option>Romance</option>
      <option>Horror</option>
      <option>Biography</option>
      <option>History</option>
      <option>Other</option>
    </select>
  </div>
  <div class="col-md-2">
    <label class="form-label">Year from</label>
    <input type="number" name="year_from" class="form-control"
           value="<?php echo isset($_GET['year_from']) ? $_GET['year_from'] : ''; ?>">
  </div>
  <div class="col-md-2">
    <label class="form-label">Year to</label>
    <input type="number" name="year_to" class="form-control"
           value="<?php echo isset($_GET['year_to']) ? $_GET['year_to'] : ''; ?>">
  </div>
  <div class="col-md-12">
    <button type="submit" class="btn btn-primary">Search</button>
    <a href="list-books.php" class="btn btn-secondary">Back to list</a>
  </div>
</form>

<?php
if (isset($_GET['title']) || isset($_GET['author']) || isset($_GET['genre']) || isset($_GET['year_from']) || isset($_GET['year_to'])) {

    $sql = "SELECT * FROM books WHERE 1=1";

    if (!empty($_GET['title']))
        $sql .= " AND book_title LIKE '%".$_GET['title']."%'";

    if (!empty($_GET['author']))
        $sql .= " AND author LIKE '%".$_GET['author']."%'";

    if (!empty($_GET['genre']))
        $sql .= " AND genre = '".$_GET['genre']."'";

    if (!empty($_GET['year_from']))
        $sql .= " AND published_year >= '".$_GET['year_from']."'";

    if (!empty($_GET['year_to']))
        $sql .= " AND published_year <= '".$_GET['year_to']."'";

    $sql .= " ORDER BY book_title";

    $results = mysqli_query($mysqli, $sql);
?>

<table class="table table-striped">
  <tr>
    <th>Title</th>
    <th>Author</th>
    <th>Genre</th>
    <th>Year</th>
    <th>Rating</th>
  </tr>
<?php while($a_row = mysqli_fetch_assoc($results)): ?>
  <tr>
    <td><a href="book-details.php?id=<?php echo $a_row['book_id']; ?>"><?php echo $a_row['book_title']; ?></a></td>
    <td><?php echo $a_row['author']; ?></td>
    <td><?php echo $a_row['genre']; ?></td>
    <td><?php echo $a_row['published_year']; ?></td>
    <td><?php echo $a_row['rating']; ?></td>
  </tr>
<?php endwhile; ?>
</table>

<?php } ?>

</div>
</body>
</html>