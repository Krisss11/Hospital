<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM patients WHERE id=$id");
$patient = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $doctor_id = $_POST['doctor_id'];

    $sql = "UPDATE patients 
            SET name='$name', age='$age', doctor_id='$doctor_id'
            WHERE id=$id";

    $conn->query($sql);
    header("Location: patients.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Редакция</title>
</head>
<body>

<h2>Редакция на пациент</h2>

<form method="POST">
    Име: <input type="text" name="name" value="<?php echo $patient['name']; ?>"><br>
    Възраст: <input type="number" name="age" value="<?php echo $patient['age']; ?>"><br>

    Лекар:
    <select name="doctor_id">
        <?php
        $doctors = $conn->query("SELECT * FROM doctors");
        while ($doc = $doctors->fetch_assoc()) {
            $selected = ($doc['id'] == $patient['doctor_id']) ? "selected" : "";
            echo "<option value='{$doc['id']}' $selected>{$doc['name']}</option>";
        }
        ?>
    </select><br>

    <button type="submit">Запази</button>
</form>

</body>
</html>