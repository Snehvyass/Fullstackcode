<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Add a book</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4" style="max-width:500px;">

<h1>Add a book</h1>

<form action="add-book.php" method="post">

  <div class="mb-3">
    <label class="form-label">Book Title</label>
    <input type="text" name="book_title" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Author</label>
    <input type="text" name="author" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control" rows="3" required></textarea>
  </div>

  <div class="mb-3">
    <label class="form-label">Genre</label>
    <select name="genre" class="form-select" required>
      <option value="">-- Select --</option>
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

  <div class="mb-3">
    <label class="form-label">Year Published</label>
    <input type="number" name="published_year" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Rating (0-10)</label>
    <input type="number" name="rating" step="0.1" min="0" max="10" class="form-control" required>
  </div>

  <input type="submit" value="Add Book" class="btn btn-primary">
  <a href="list-books.php" class="btn btn-secondary">Cancel</a>

</form>
</div>
</body>
</html>