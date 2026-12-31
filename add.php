<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $_POST['festival_name'];
    $days = $_POST['days'];
    $city_id = $_POST['city_id'];

    $stmt = $pdo->prepare(
        "INSERT INTO exam_festivals (festival_name, days, city_id)
         VALUES (?, ?,?)"
    );

    $stmt->execute([$name, $days, $city_id]);

    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Festival</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Add Festival</h1>

<form method="POST">

    <label>Festival Name:</label>
    <input type="text" name="festival_name" required>

    <label>Days:</label>
      <input type="text" name="days" required>

    <label>City:</label>
      <input type="text" name="city_id" required>

    

    <button type="submit">Add Festival</button>

</form>

<a href="index.php">Back</a>

</body>
</html> 
