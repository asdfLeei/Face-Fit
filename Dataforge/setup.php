<?php
/**
 * Setup Script - Initialize Database
 * Run this once to create the database and tables
 * Access: http://localhost/Dataforge/setup.php
 */

// Suppress output to detect headers already sent
ob_start();

// Check if already setup
if (file_exists(__DIR__ . '/config/.setup_complete')) {
    die('System already configured. Delete config/.setup_complete to reconfigure.');
}

echo '<!DOCTYPE html>
<html>
<head>
    <title>Dataforge Setup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f7fa; }
        .setup-container { max-width: 600px; margin-top: 50px; }
    </style>
</head>
<body>
    <div class="container setup-container">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4>Dataforge - Setup Wizard</h4>
            </div>
            <div class="card-body">';

try {
    // Step 1: Connect to MySQL without database
    $conn = new mysqli('localhost', 'root', '');
    
    if ($conn->connect_error) {
        throw new Exception('Failed to connect to MySQL: ' . $conn->connect_error);
    }
    
    echo '<p>✓ Connected to MySQL</p>';
    
    // Step 2: Create database
    $dbName = 'dataforge_db';
    $createDbQuery = "CREATE DATABASE IF NOT EXISTS $dbName";
    
    if ($conn->query($createDbQuery)) {
        echo "<p>✓ Database '$dbName' created/verified</p>";
    } else {
        throw new Exception('Failed to create database: ' . $conn->error);
    }
    
    // Step 3: Select database
    if (!$conn->select_db($dbName)) {
        throw new Exception('Failed to select database: ' . $conn->error);
    }
    
    echo "<p>✓ Database '$dbName' selected</p>";
    
    // Step 4: Read and execute SQL schema
    $sqlFile = __DIR__ . '/config/database.sql';
    
    if (!file_exists($sqlFile)) {
        throw new Exception('database.sql file not found');
    }
    
    $sql = file_get_contents($sqlFile);
    
    // Split SQL statements and execute
    $statements = array_filter(
        array_map('trim', explode(';', $sql)),
        function($s) { return !empty($s) && !preg_match('/^(CREATE DATABASE|USE)/', $s); }
    );
    
    foreach ($statements as $statement) {
        if (!empty(trim($statement))) {
            if (!$conn->query($statement . ';')) {
                throw new Exception('SQL Error: ' . $conn->error . '<br>Query: ' . substr($statement, 0, 100) . '...');
            }
        }
    }
    
    echo '<p>✓ Database tables created</p>';
    
    // Step 5: Check file structure
    $required_dirs = [
        '/uploads',
        '/assets/css',
        '/assets/js',
        '/api',
        '/includes'
    ];
    
    foreach ($required_dirs as $dir) {
        $path = __DIR__ . $dir;
        if (!is_dir($path)) {
            mkdir($path, 0755, true);
        }
        echo "<p>✓ Folder structure verified: " . $dir . "</p>";
    }
    
    // Step 6: Create .setup_complete marker
    $marker_file = __DIR__ . '/config/.setup_complete';
    if (!is_dir(__DIR__ . '/config')) {
        mkdir(__DIR__ . '/config', 0755, true);
    }
    file_put_contents($marker_file, date('Y-m-d H:i:s'));
    
    echo '<div class="alert alert-success mt-4">
            <h5>✓ Setup Complete!</h5>
            <p>Your Dataforge system is ready.</p>
            <p><a href="index.php" class="btn btn-primary">Go to Dashboard</a></p>
        </div>';
    
    $conn->close();
    
} catch (Exception $e) {
    echo '<div class="alert alert-danger">
            <h5>✗ Setup Error</h5>
            <p>' . $e->getMessage() . '</p>
            <p><small>Check your MySQL connection and try again.</small></p>
        </div>';
}

echo '  </div>
        </div>
    </div>
</body>
</html>';

ob_end_flush();
?>
