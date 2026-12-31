<?php
require 'connect.php';

$sql = "SELECT exam_festivals.*, exam_cities.city_name
        FROM exam_festivals
        JOIN exam_cities
        ON exam_festivals.city_id = exam_cities.city_id";

$festival_name = $pdo->query($sql)->fetchAll();
?>

<h1>Festivals</h1>

<a href="add.php">Add Festival</a>

<table border="1" cellpadding="10">
<tr>
    <th>Name</th>
    <th>Days</th>
    <th>City</th>
</tr>

<?php foreach ($festival_name as $festival): ?>
<tr>
    <td><?= htmlspecialchars($Name['festival_name']) ?></td>
    <td><?= htmlspecialchars($Days['days']) ?></td>
    <td><?= htmlspecialchars($City['City']) ?></td>
</tr>
<?php endforeach; ?>

</table>


