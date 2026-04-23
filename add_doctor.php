<?php
session_start();

if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "hospital");

if ($conn->connect_error) {
    die("Грешка при връзка с базата!");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $specialty = trim($_POST["specialty"]);

    if ($name !== "" && $specialty !== "") {
        $stmt = $conn->prepare("INSERT INTO doctors (name, specialty) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $specialty);

        if ($stmt->execute()) {
            $message = "✔ Лекарят е добавен успешно!";
        } else {
            $message = "❌ Грешка при запис!";
        }

        $stmt->close();
    } else {
        $message = "❌ Попълни всички полета!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Добави лекар</title>
</head>
<body>

<h2>Добавяне на лекар</h2>

<p><?php echo $message; ?></p>

<form method="POST">
    <label>Име:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Специалност:</label><br>
    <input type="text" name="specialty" required><br><br>

    <button type="submit">Добави</button>
</form>

</body>
</html>