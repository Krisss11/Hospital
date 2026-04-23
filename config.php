<?php
$conn = new mysqli("localhost", "root", "", "Hospital");

if ($conn->connect_error) {
    die("Грешка: " . $conn->connect_error);
}

$result = $conn->query("DESCRIBE users");
$columns = [];
while ($row = $result->fetch_assoc()) {
    $columns[] = $row['Field'];
}
if (!in_array('specialty', $columns)) {
    $conn->query("ALTER TABLE users ADD COLUMN specialty VARCHAR(255) DEFAULT ''");
}
?>