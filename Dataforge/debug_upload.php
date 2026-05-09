<?php
/**
 * Debug Upload Test
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "=== Dataforge Upload Debug ===\n\n";

// Check PHP version
echo "PHP Version: " . phpversion() . "\n";

// Check file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    echo "File received: " . $_FILES['file']['name'] . "\n";
    echo "File size: " . $_FILES['file']['size'] . "\n";
    echo "File type: " . $_FILES['file']['type'] . "\n";
    echo "File error: " . $_FILES['file']['error'] . "\n";
    echo "Temp name: " . $_FILES['file']['tmp_name'] . "\n";
    
    // Try to move file
    $uploadDir = __DIR__ . '/uploads/';
    if (!is_dir($uploadDir)) {
        echo "Creating uploads directory...\n";
        if (mkdir($uploadDir, 0755, true)) {
            echo "Directory created\n";
        } else {
            echo "Failed to create directory\n";
        }
    }
    
    echo "Uploads dir: " . $uploadDir . "\n";
    echo "Writable: " . (is_writable($uploadDir) ? "Yes" : "No") . "\n";
    
    $newName = $uploadDir . uniqid() . '.csv';
    if (move_uploaded_file($_FILES['file']['tmp_name'], $newName)) {
        echo "File moved to: " . $newName . "\n";
    } else {
        echo "Failed to move file\n";
    }
} else {
    echo "No file received or not POST request\n";
}

// Check database
echo "\nDatabase Check:\n";
require_once __DIR__ . '/config/database.php';

if (defined('DB_CONNECTION_ERROR')) {
    echo "Database Error: " . DB_CONNECTION_ERROR . "\n";
} else if ($conn->connect_error) {
    echo "Database Error: " . $conn->connect_error . "\n";
} else {
    echo "Database connected\n";
    
    // Check tables
    $tables = ['uploaded_files', 'raw_data', 'cleaned_data', 'data_profiles', 'cleaning_operations', 'insights', 'visualizations', 'quality_metrics'];
    foreach ($tables as $table) {
        $result = $conn->query("SHOW TABLES LIKE '$table'");
        echo "Table '$table': " . ($result->num_rows > 0 ? "Exists" : "Missing") . "\n";
    }
}

$conn->close();
?>
