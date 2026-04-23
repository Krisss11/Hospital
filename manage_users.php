<?php
session_start();

// su-user access
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit();
}

include 'config.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['approve_id']) && is_numeric($_POST['approve_id'])) {
        $user_id = $_POST['approve_id'];
        $specialty = trim($_POST['specialty'] ?? '');

        $stmt = $conn->prepare("SELECT username, role FROM users WHERE id = ? AND status = 'pending'");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            $username = $row['username'];
            $role = $row['role'];

            if ($role === 'doctor') {
                $stmt3 = $conn->prepare("UPDATE users SET status = 'active', specialty = ? WHERE id = ?");
                $stmt3->bind_param("si", $specialty, $user_id);
            } else {
                $stmt3 = $conn->prepare("UPDATE users SET status = 'active' WHERE id = ?");
                $stmt3->bind_param("i", $user_id);
            }

            if ($stmt3->execute()) {
                if ($role === 'doctor') {
                    $stmt2 = $conn->prepare("INSERT INTO doctors (name, specialty) VALUES (?, ?)");
                    $stmt2->bind_param("ss", $username, $specialty);
                    $stmt2->execute();
                    $stmt2->close();
                }
                $message = "✔ Потребителят е одобрен успешно!";
            } else {
                $message = "❌ Грешка при одобряване!";
            }
            $stmt3->close();
        } else {
            $message = "❌ Потребителят не е намерен или вече е одобрен!";
        }

        $stmt->close();
    }

    if (isset($_POST['save_specialty']) && is_numeric($_POST['user_id'])) {
        $user_id = $_POST['user_id'];
        $specialty = trim($_POST['specialty'] ?? '');

        $stmt = $conn->prepare("SELECT username, role, status FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            if ($row['role'] === 'doctor') {
                $stmt2 = $conn->prepare("UPDATE users SET specialty = ? WHERE id = ?");
                $stmt2->bind_param("si", $specialty, $user_id);
                if ($stmt2->execute()) {
                    if ($row['status'] === 'active') {
                        $stmt3 = $conn->prepare("UPDATE doctors SET specialty = ? WHERE name = ?");
                        $stmt3->bind_param("ss", $specialty, $row['username']);
                        $stmt3->execute();
                        $stmt3->close();
                    }
                    $message = "✔ Специалността е записана успешно!";
                } else {
                    $message = "❌ Грешка при запис на специалността!";
                }
                $stmt2->close();
            } else {
                $message = "❌ Само лекари могат да имат специалност.";
            }
        } else {
            $message = "❌ Потребителят не е намерен.";
        }
        $stmt->close();
    }
}

// check pending users
$sql = "SELECT id, username, role, specialty FROM users WHERE status = 'pending'";
$result = $conn->query($sql);

//edit specialty
$activeDoctors = $conn->query("SELECT id, username, specialty FROM users WHERE role = 'doctor' AND status = 'active'");
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Управление на потребители</title>
</head>
<body>

<h2>Чакащи за одобрение потребители</h2>

<p><?php echo $message; ?></p>

<?php if ($result && $result->num_rows > 0): ?>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Потребителско име</th>
            <th>Роля</th>
            <th>Специалност</th>
            <th>Действие</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['username']; ?></td>
                <td><?php echo $row['role']; ?></td>
                <td>
                    <?php if ($row['role'] === 'doctor'): ?>
                        <input type="text" name="specialty" form="approve_<?php echo $row['id']; ?>" value="<?php echo htmlspecialchars($row['specialty']); ?>" placeholder="Специалност" required>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
                <td>
                    <form id="approve_<?php echo $row['id']; ?>" method="post" style="margin:0; display:inline-block;">
                        <input type="hidden" name="approve_id" value="<?php echo $row['id']; ?>">
                        <button type="submit">Одобри</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
<?php else: ?>
    <p>Няма чакащи потребители.</p>
<?php endif; ?>

<h2>Активни лекари</h2>

<?php if ($activeDoctors && $activeDoctors->num_rows > 0): ?>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Потребителско име</th>
            <th>Специалност</th>
            <th>Действие</th>
        </tr>
        <?php while ($doctor = $activeDoctors->fetch_assoc()): ?>
            <tr>
                <td><?php echo $doctor['id']; ?></td>
                <td><?php echo $doctor['username']; ?></td>
                <td>
                    <input type="text" name="specialty" form="specialty_<?php echo $doctor['id']; ?>" value="<?php echo htmlspecialchars($doctor['specialty']); ?>" placeholder="Специалност">
                </td>
                <td>
                    <form id="specialty_<?php echo $doctor['id']; ?>" method="post" style="margin:0; display:inline-block;">
                        <input type="hidden" name="user_id" value="<?php echo $doctor['id']; ?>">
                        <button type="submit" name="save_specialty">Запази</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
<?php else: ?>
    <p>Няма активни лекари за редакция.</p>
<?php endif; ?>

<a href="index.php">Назад</a>

</body>
</html>