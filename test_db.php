<?php
include 'config.php';

// Test connection
echo "Connected to database: " . $dbname . "<br>";

// Show tables
$result = $conn->query("SHOW TABLES");
echo "Tables in database:<br>";
while($row = $result->fetch_array()) {
    echo "- " . $row[0] . "<br>";
}

// Count properties
$count = $conn->query("SELECT COUNT(*) as total FROM properties");
$total = $count->fetch_assoc();
echo "Total properties: " . $total['total'];
?>