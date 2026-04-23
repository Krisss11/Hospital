<?php
include 'config.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Лекари</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Лекари</h1>

<a href="index.php">Начало</a>

<table border="1">
<tr>
    <th>ID</th>
    <th>Име</th>
    <th>Специалност</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM doctors");

while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['specialty']}</td>
    </tr>";
}
?>

</table>

</body>
</html>