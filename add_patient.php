<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $doctor_id = $_POST['doctor_id'];

    $sql = "INSERT INTO patients (name, age, doctor_id)
            VALUES ('$name', '$age', '$doctor_id')";

    $conn->query($sql);
    header("Location: patients.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Добави пациент</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Болнична система</h1>

<ul>
    <li><a href="index.php">Начало</a></li>
    <li><a href="patients.php">Пациенти</a></li>
    <li><a href="doctors.php">Лекари</a></li>
    <?php if (isset($_SESSION['role']) && strtolower($_SESSION['role']) === 'admin'): ?>
        <li><a href="manage_users.php">Управление на потребители</a></li>
    <?php endif; ?>
</ul>

<h2>Добавяне на пациент</h2>

<form method="POST">
    Име:
    <input type="text" name="name" required>

    Възраст:
    <input type="number" name="age" required>

    Лекар:
    <select name="doctor_id">
        <?php
        $doctors = $conn->query("SELECT * FROM doctors");
        while ($doc = $doctors->fetch_assoc()) {
            echo "<option value='{$doc['id']}'>{$doc['name']}</option>";
        }
        ?>
    </select>

    <button type="submit">Добави</button>
</form>

</body>
</html>