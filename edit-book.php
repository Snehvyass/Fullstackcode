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

$sql = "SELECT * FROM books WHERE book_id = {$id}";
$rst = mysqli_query($mysqli, $sql);
$a_row = mysqli_fetch_assoc($rst);

?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Edit book</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4" style="max-width:500px;">

<h1>Edit book</h1>

<form action="update-book.php" method="post">
  <input type="hidden" name="book_id" value="<?=$a_row['book_id']?>">

  <div class="mb-3">
    <label class="form-label">Book Title</label>
    <input type="text" name="book_title" class="form-control" value="<?=$a_row['book_title']?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Author</label>
    <input type="text" name="author" class="form-control" value="<?=$a_row['author']?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control" rows="3" required><?=$a_row['description']?></textarea>
  </div>

  <div class="mb-3">
    <label class="form-label">Genre</label>
    <select name="genre" class="form-select" required>
      <option value="">-- Select --</option>
      <?php
      $genres = ['Classic','Fantasy','Sci-Fi','Mystery','Thriller','Romance','Horror','Biography','History','Other'];
      foreach($genres as $g) {
          $sel = ($a_row['genre'] == $g) ? 'selected' : '';
          echo "<option $sel>$g</option>";
      }
      ?>
    </select>
  </div>

  <div class="mb-3">
    <label class="form-label">Year Published</label>
    <input type="number" name="published_year" class="form-control" value="<?=$a_row['published_year']?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Rating (0-10)</label>
    <input type="number" name="rating" step="0.1" min="0" max="10" class="form-control" value="<?=$a_row['rating']?>" required>
  </div>

  <input type="submit" value="Save Changes" class="btn btn-primary">
  <a href="list-books.php" class="btn btn-secondary">Cancel</a>

</form>
</div>
</body>
</html>