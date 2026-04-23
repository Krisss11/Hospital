<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include 'config.php';

$message = "";

// save
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);
    $role = trim($_POST["role"]);

    $specialty = trim($_POST['specialty'] ?? '');

    if ($username !== "" && $password !== "" && $role !== "") {
        if ($role === 'doctor' && $specialty === '') {
            $message = "❌ Моля, въведете специалност за лекар.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $status = ($role === 'doctor') ? 'pending' : 'active';
            if ($role !== 'doctor') {
                $specialty = '';
            }

            $stmt = $conn->prepare("INSERT INTO users (username, password, role, status, specialty) VALUES (?, ?, ?, ?, ?)");
            
            if ($stmt === false) {
                $message = "ERROR: " . $conn->error;
            } else {
                $stmt->bind_param("sssss", $username, $hashed_password, $role, $status, $specialty);

                if ($stmt->execute()) {
                    if ($role === 'doctor') {
                        $message = "Doctor registration sent! Admin will review.";
                    } else {
                        $message = "User created successfully!";
                    }
                } else {
                    $message = "ERROR: " . $stmt->error;
                }

                $stmt->close();
            }
        }
    } else {
        $message = "❌ Попълни всички полета!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Добави потребител</title>
</head>
<body>

<h2>Добавяне на потребител</h2>

<p><?php echo $message; ?></p>

<form method="POST">
    <label>Потребителско име:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Парола:</label><br>
    <input type="password" name="password" required><br><br>

    <label>Роля:</label><br>
    <select name="role" id="role" required onchange="toggleSpecialty()">
        <option value="">Избери роля</option>
        <option value="user">Потребител</option>
        <option value="doctor">Лекар</option>
    </select><br><br>

    <div id="specialty-field" style="display:none;">
        <label>Специалност:</label><br>
        <input type="text" name="specialty" id="specialty"><br><br>
    </div>

    <button type="submit">Добави</button>
</form>

<script>
function toggleSpecialty() {
    var role = document.getElementById('role').value;
    document.getElementById('specialty-field').style.display = role === 'doctor' ? 'block' : 'none';
}
window.addEventListener('load', toggleSpecialty);
</script>

</body>
</html>