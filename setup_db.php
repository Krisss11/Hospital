<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config.php';

echo "<h2>Database Setup</h2>";

// Check if status column exists
$result = $conn->query("DESCRIBE users");
$columns = [];
while($row = $result->fetch_assoc()) {
    $columns[] = $row['Field'];
}

echo "<p><strong>Current columns:</strong> " . implode(", ", $columns) . "</p>";

if (!in_array('status', $columns)) {
    echo "<p>Adding status column...</p>";
    $sql = "ALTER TABLE users ADD COLUMN status VARCHAR(20) DEFAULT 'active'";
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color:green;'><strong>Success! Status column added.</strong></p>";
    } else {
        echo "<p style='color:red;'><strong>Error:</strong> " . $conn->error . "</p>";
    }
} else {
    echo "<p style='color:blue;'><strong>Status column already exists!</strong></p>";
}

// Show updated table structure
echo "<h3>Updated table structure:</h3>";
$result = $conn->query("DESCRIBE users");
echo "<table border='1' style='border-collapse:collapse;'>";
echo "<tr style='background-color:#f0f0f0;'><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
while($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['Field'] . "</td>";
    echo "<td>" . $row['Type'] . "</td>";
    echo "<td>" . $row['Null'] . "</td>";
    echo "<td>" . $row['Key'] . "</td>";
    echo "<td>" . $row['Default'] . "</td>";
    echo "</tr>";
}
echo "</table>";

echo "<br><a href='add_user.php'>Go to Add User</a>";

$conn->close();
?>
