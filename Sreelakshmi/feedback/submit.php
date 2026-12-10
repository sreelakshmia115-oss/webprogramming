<?php
if ($_SERVER["REQUEST_METHOD"] !="POST"){
    header("location:index.html");
    exit;
}
$name=htmlspecialchars(trim($_POST["name"]));
$subject=htmlspecialchars($_POST["subject"]);
$rating=(int)$_POST["rating"];
$comments = htmlspecialchars(trim($_POST["comments"])); 
$comments = str_replace(array("\r", "\n", "|"), " ", $comments); 
 
if ($name == "" || $rating < 1 || $rating > 5) { 
  die("Invalid input. <a href='index.html'>Go back</a>"); 
} 
 
$line = date("d-m-Y H:i") . "|" . $name . "|" . $subject . "|" . 
        $rating . "|" . $comments . PHP_EOL; 
file_put_contents("feedback.txt", $line, FILE_APPEND | LOCK_EX); 
 
echo "<h3>Thank you, $name! Your feedback has been saved.</h3>"; 
echo "<a href='index.html'>Submit another</a> | <a href='view.php'>View all</a>";
?>