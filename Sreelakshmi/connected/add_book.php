<?php 
include "db.php"; 
$msg = ""; 
if ($_SERVER["REQUEST_METHOD"] == "POST") { 
  $acc  = (int)$_POST["acc"]; 
  $stmt = mysqli_prepare($conn, 
    "INSERT INTO books (accession_no, title, authors, edition, publisher) 
     VALUES (?, ?, ?, ?, ?)"); 
  mysqli_stmt_bind_param($stmt, "issss", $acc, $_POST["title"], 
                         $_POST["authors"], $_POST["edition"], $_POST["publisher"]); 
  if (mysqli_stmt_execute($stmt)) { 
    $msg = "<p style='color:green'>Book added successfully.</p>"; 
  } else { 
    $msg = "<p style='color:red'>Error: " . mysqli_error($conn) . 
           " (Accession number may already exist)</p>"; 
  } 
} 
?> 
<!DOCTYPE html> 
<html> 
<head><title>Add Book</title></head> 
<body> 
<h2>Add Book Information</h2> 
<?php echo $msg; ?> 
<form method="post"> 
  <table cellpadding="5"> 
    <tr><td>Accession Number</td><td><input type="number" name="acc" 
required></td></tr> 
    <tr><td>Title</td><td><input type="text" name="title" required></td></tr> 
    <tr><td>Authors</td><td><input type="text" name="authors" required></td></tr> 
    <tr><td>Edition</td><td><input type="text" name="edition" required></td></tr> 
    <tr><td>Publisher</td><td><input type="text" name="publisher" 
required></td></tr> 
    <tr><td></td><td><input type="submit" value="Add Book"></td></tr> 
  </table> 
</form> 
<a href="search_book.php">Search for a book</a> 
</body> 
</html> 