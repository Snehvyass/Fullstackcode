<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Book Search</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">

<h1>Book Search</h1>

<form class="row g-3">
  <div class="col-auto">
    <input type="text" class="form-control" id="searchBox" placeholder="Search for a book...">
  </div>
</form>

<p id="results" class="mt-3"></p>

<p class="mt-3">
  <a href="list-books.php" class="btn btn-secondary">View all books</a>
</p>

</div>

<script>

// Listen for key presses in search box
document.getElementById("searchBox").addEventListener("keyup", doSearch);

// Function called when searching
function doSearch() {

  // Get keyword from search box
  keywords = document.getElementById("searchBox").value;

  // Call server script, passing our keyword
  fetch("ajax.php?search=" + keywords)

  // Convert response string to json object
  .then(response => response.json())

  .then(response => {

    // Clear result box
    document.getElementById("results").innerHTML = '';

    // Loop through data and add to result box
    response.forEach(book => {
      document.getElementById("results").innerHTML +=
        '<a href="book-details.php?id=' + book.book_id + '">' + book.book_title + '</a> by ' + book.author + '<br>';
    });

  });

}

</script>
</body>
</html>