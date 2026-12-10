<?php include "db.php"; ?> 
<!DOCTYPE html> 
<html> 
<head> 
  <title>Search Book</title> 
  <style> 
    table { border-collapse: collapse; } 
    th, td { border: 1px solid #333; padding: 6px 10px; } 
    th { background: #ddd; } 
  </style> 
</head> 
<body> 
<h2>Search Book by Title</h2> 
<form method="get"> 
  Title: <input type="text" name="title" required> 
  <input type="submit" value="Search"> 
</form> 
<?php 
if (isset($_GET["title"])) { 
  $like = "%" . $_GET["title"] . "%"; 
  $stmt = mysqli_prepare($conn, 
    "SELECT accession_no, title, authors, edition, publisher 
     FROM books WHERE title LIKE ?"); 
  mysqli_stmt_bind_param($stmt, "s", $like); 
  mysqli_stmt_execute($stmt); 
  $res = mysqli_stmt_get_result($stmt); 
 
  echo "<h3>Search Results</h3>"; 
  if (mysqli_num_rows($res) > 0) { 
    echo "<table><tr><th>Accession No</th><th>Title</th><th>Authors</th> 
          <th>Edition</th><th>Publisher</th></tr>"; 
    while ($r = mysqli_fetch_assoc($res)) { 
      echo "<tr><td>" . $r["accession_no"] . "</td><td>" . 
           htmlspecialchars($r["title"]) . "</td><td>" . 
           htmlspecialchars($r["authors"]) . "</td><td>" . 
           htmlspecialchars($r["edition"]) . "</td><td>" . 
           htmlspecialchars($r["publisher"]) . "</td></tr>"; 
    } 
    echo "</table>"; 
  } else { 
    echo "No book found with that title."; 
  } 
} 
?> 
<p><a href="add_book.php">Add a book</a></p> 
</body> 
</html> 