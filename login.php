<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<?php
session_start();
include 'config.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT id, username, role, status FROM users 
            WHERE username='$username' 
            AND password='$password' 
            AND status='active'";

    $result = $conn->query($sql);

    if ($result && $result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['user'] = $row['username'];
        $role = $row['role'];
        if (empty($role) && $row['username'] === 'admin') {
            $role = 'admin';
        }
        $_SESSION['role'] = strtolower($role);
        header("Location: index.php");
        exit();
    } else {
        $error = "Грешно име или парола!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Вход</h1>

<form method="POST">
    <input type="text" name="username" placeholder="Потребител" required>
    <input type="password" name="password" placeholder="Парола" required>
    <button type="submit">Вход</button>
</form>

<p style="color:red;">
    <?php echo $error; ?>
</p>

</body>
</html>