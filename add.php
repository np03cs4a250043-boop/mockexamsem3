<?php
require 'connect.php';

?>


<!DOCTYPE html>
<html>

<header>
	<h1>Mock Test</h1>
</header>
<body>
	<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
	snackName: <input type="text" name="snackName"><br>
	price: <input type="number" name="price" step="0.01"><br>
	<input type="submit">
	</form>

	<?php

try {
	$snackName = $price = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $SnackName = trim($_POST["snackName"]);
  $Price = $_POST["price"];
}

// echo htmlspecialchars($snackName);
// echo $price;
  $sql = "INSERT INTO exam_snacks (snackName, price) VALUES (:snackName, :price)";
  // Prepare the SQL query template
  $stmt = $pdo->prepare($sql);
  // Bind parameters
  $stmt->bindParam(':snackName', $snackName, PDO::PARAM_STR);
  $stmt->bindParam(':price', $price, PDO::PARAM_STR);

  // Execute with values
  if ($SnackName !== null && $Price !== null) {
  	$snackName = $SnackName;
	 $price = $Price;
	  $stmt->execute();
	   echo "New records created successfully";

	   header("index.php");
  }else{
  	echo "Please input values";
  }
  

 
} catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}

$stmt = null;
$pdo = null;
?>

</body>
</html>