<?php
// debug_carwash.php - Temporary file to test the booking
require_once('dbConfig.php');

echo "<h2>Debug Information</h2>";

// Check if we can connect to database
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
echo "✓ Database connected successfully<br>";

// Check if tables exist
$tables = ['carwash_bookings', 'fleet_vehicles'];
foreach ($tables as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    if ($result->num_rows > 0) {
        echo "✓ Table '$table' exists<br>";
    } else {
        echo "✗ Table '$table' does NOT exist<br>";
    }
}

// Show POST data
echo "<h3>POST Data:</h3>";
echo "<pre>";
print_r($_POST);
echo "</pre>";

// Test the database structure
echo "<h3>Database Structure:</h3>";
$result = $conn->query("DESCRIBE carwash_bookings");
if ($result) {
    echo "carwash_bookings columns:<br>";
    while ($row = $result->fetch_assoc()) {
        echo " - {$row['Field']} ({$row['Type']})<br>";
    }
} else {
    echo "Error describing carwash_bookings: " . $conn->error . "<br>";
}

$conn->close();
?>