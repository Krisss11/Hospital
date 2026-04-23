<?php
include 'config.php';

$sql = "ALTER TABLE users ADD COLUMN status VARCHAR(20) DEFAULT 'active'";

if ($conn->query($sql) === TRUE) {
    echo "Колоната status е добавена успешно!";
} else {
    echo "Грешка: " . $conn->error;
}

$conn->close();
?>