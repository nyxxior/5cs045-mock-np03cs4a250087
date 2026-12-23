<?php
require __DIR__ . '/connect.php';
echo 'Connected';

try {
  $sql = "INSERT INTO exam_books (bookID,title, pages) VALUES (:bookID,:title, :pages)";
  // Prepare the SQL query template
  $stmt = $pdo->prepare($sql);
  // Bind parameters
  $stmt->bindParam(':bookID', $bookID, PDO::PARAM_STR);
  $stmt->bindParam(':title', $title, PDO::PARAM_STR);
  $stmt->bindParam(':pages', $pages, PDO::PARAM_STR);
  

  // Execute with values
  $bookID = "4";
  $title = "godspeed";
  $pages = "444";
  $stmt->execute();

  echo "New records created successfully";
} catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}


try {
  $sql = "SELECT bookID, title, pages FROM exam_books";
  // Execute the SQL query
  $result = $pdo->query($sql);
  // Process the result set
  if ($result->rowCount() > 0) {
    echo "<table><tr><th>bookID</th><th>title</th><th>pages</th></tr>";
    // Output data of each row
    while($row = $result->fetch()) {
      echo "<tr>";
      echo "<td>" . $row['bookID'] . "</td>";
      echo "<td>" . $row['title'] . "</td>";
      echo "<td>" . $row['pages'] . "</td>";
      echo "</tr>";
    }
    echo "</table>";
    unset($result);
  } else {
    echo "No records found.";
  }
} catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}

?>
<html>
<body>
	<head>
	<link rel="stylesheet" href="styles.css">
</head>

<h1>Books (Exam) </h1>
<form action="" method="post">
Book title: <input type="text" name="title"><br>
Pages: <input type="int" name="pages"><br>
<input type="submit">
</form>

</body>
</html>

<!-- <html>
<head>
	<link rel="stylesheet" href="styles.css">
</head>
<body>

	Title: <?php echo htmlspecialchars($_POST["title"]); ?><br>
Number of pages: <?php echo htmlspecialchars($_POST["pages"]); ?>


</body>
</html>
 -->