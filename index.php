<?php session_start(); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Болница</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Болнична система</h1>

<ul>
    <li><a href="patients.php">Пациенти</a></li>
    <li><a href="doctors.php">Лекари</a></li>
    <li><a href="add_patient.php">Добави пациент</a></li>
    <li><a href="add_user.php">Регистрирай се</a></li>
    <?php if (isset($_SESSION['role']) && strtolower($_SESSION['role']) === 'admin'): ?>
        <li><a href="manage_users.php">Управление на потребители</a></li>
    <?php endif; ?>
    <li><a href="logout.php">Изход</a></li>
</ul>

<?php
if (isset($_SESSION['user'])) {
    echo "<h2>Здравей, " . $_SESSION['user'] . "!</h2>";
} else {
    echo "<a href='login.php'>Вход</a>";
}
?>

</body>
</html>