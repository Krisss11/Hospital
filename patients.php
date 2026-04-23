<?php
session_start();
include 'config.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Пациенти</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Болнична система</h1>

<ul>
    <li><a href="index.php">Начало</a></li>
    <li><a href="patients.php">Пациенти</a></li>
    <li><a href="doctors.php">Лекари</a></li>
    <li><a href="add_patient.php">Добави пациент</a></li>
    <?php if (isset($_SESSION['role']) && strtolower($_SESSION['role']) === 'admin'): ?>
        <li><a href="manage_users.php">Управление на потребители</a></li>
    <?php endif; ?>
</ul>

<h2>Списък с пациенти</h2>

<table>
<tr>
    <th>Име</th>
    <th>Възраст</th>
    <th>Лекар</th>
    <th>Действия</th>
</tr>

<?php
$sql = "SELECT patients.id, patients.name, patients.age, doctors.name AS doctor
        FROM patients
        JOIN doctors ON patients.doctor_id = doctors.id";

$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['name']}</td>
        <td>{$row['age']}</td>
        <td>{$row['doctor']}</td>
        <td>
            <a href='edit_patient.php?id={$row['id']}'>Редакция</a> |
            <a href='delete_patient.php?id={$row['id']}'>Изтрий</a>
        </td>
    </tr>";
}
?>

</table>

</body>
</html>