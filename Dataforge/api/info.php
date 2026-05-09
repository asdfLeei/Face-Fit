<?php
/**
 * Dataforge - System Information
 * Shows installed version, configuration, and system details
 */

header('Content-Type: application/json');

try {
    require_once 'config/database.php';
    
    // Get system info
    $info = [
        'system' => [
            'name' => 'Dataforge',
            'version' => '1.0.0',
            'description' => 'Data Cleaning & Analytics System',
            'author' => 'BAT403 Enterprise Data Management',
            'created' => '2026'
        ],
        'environment' => [
            'php_version' => phpversion(),
            'php_os' => PHP_OS,
            'web_server' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
            'document_root' => $_SERVER['DOCUMENT_ROOT'] ?? 'Unknown'
        ],
        'database' => [
            'host' => DB_HOST,
            'name' => DB_NAME,
            'user' => DB_USER,
            'connection' => 'Active'
        ],
        'paths' => [
            'uploads' => realpath('uploads/') ?: 'Not found',
            'config' => realpath('config/') ?: 'Not found',
            'api' => realpath('api/') ?: 'Not found',
            'includes' => realpath('includes/') ?: 'Not found'
        ],
        'features' => [
            'file_upload' => true,
            'data_profiling' => true,
            'data_cleaning' => true,
            'analytics' => true,
            'visualization' => true,
            'export' => false
        ],
        'features_planned' => [
            'user_authentication',
            'data_export_pdf',
            'machine_learning',
            'real_time_monitoring',
            'api_rate_limiting'
        ]
    ];
    
    // Check if database is connected
    if ($conn->ping()) {
        $info['database']['connection'] = 'Connected';
        
        // Get database stats
        $result = $conn->query("SELECT COUNT(*) as count FROM uploaded_files");
        $row = $result->fetch_assoc();
        $info['database']['files_uploaded'] = $row['count'];
    }
    
    echo json_encode($info, JSON_PRETTY_PRINT);
    
} catch (Exception $e) {
    echo json_encode([
        'error' => $e->getMessage()
    ]);
}
?>
