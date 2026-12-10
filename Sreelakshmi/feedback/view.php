<!DOCTYPE html> 
<html> 
<head> 
  <title>All Feedback</title> 
  <style> 
    table { border-collapse: collapse; } 
    th, td { border: 1px solid #333; padding: 6px 10px; } 
    th { background: #ddd; } 
  </style> 
</head> 
<body> 
<center>
    <h2>Feedback Received</h2> 
<?php 
if (!file_exists("feedback.txt")) { 
  echo "No feedback yet."; 
} else { 
  $lines = file("feedback.txt", FILE_IGNORE_NEW_LINES); 
  echo "<table><tr><th>Date</th><th>Name</th><th>Subject</th> 
        <th>Rating</th><th>Comments</th></tr>"; 
  foreach ($lines as $l) { 
    $f = explode("|", $l); 
    echo "<tr><td>$f[0]</td><td>$f[1]</td><td>$f[2]</td> 
          <td>$f[3]</td><td>$f[4]</td></tr>"; 
  } 
  echo "</table>"; 
} 
?> 
<p><a href="index.html">Back to form</a></p>
</center> 
</body> 

</html> 