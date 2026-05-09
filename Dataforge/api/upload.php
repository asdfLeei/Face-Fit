<?php
/**
 * API Endpoint: Upload File
 * Fixed version with better error handling
 */

// Set error reporting BEFORE anything else
error_reporting(E_ALL);
ini_set('display_errors', 0);  // Don't display errors to output
ini_set('log_errors', 1);       // Log errors instead

// Set JSON header FIRST
header('Content-Type: application/json; charset=utf-8');

// Check uploads directory exists and is writable
$uploadsDir = __DIR__ . '/../uploads/';
if (!is_dir($uploadsDir)) {
    @mkdir($uploadsDir, 0755, true);
}

if (!is_writable($uploadsDir)) {
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'message' => 'Uploads directory is not writable. Please check folder permissions.'
    ]);
    exit;
}

// Require files
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/DataProcessor.php';

// Check database connection
if (defined('DB_CONN_FAILED') && DB_CONN_FAILED) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database connection failed. Please check your database setup.']);
    exit;
}

// Check request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Only POST requests allowed']);
    exit;
}

// Check if file was uploaded
if (!isset($_FILES['file'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'No file uploaded']);
    exit;
}

// Check for file upload errors
if ($_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    $errorMessages = [
        UPLOAD_ERR_INI_SIZE => 'File size exceeds php.ini upload_max_filesize',
        UPLOAD_ERR_FORM_SIZE => 'File size exceeds form MAX_FILE_SIZE',
        UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
        UPLOAD_ERR_NO_FILE => 'No file was uploaded',
        UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
        UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
        UPLOAD_ERR_EXTENSION => 'A PHP extension blocked the file upload'
    ];
    
    $errorMsg = $errorMessages[$_FILES['file']['error']] ?? 'Unknown upload error';
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $errorMsg]);
    exit;
}

try {
    // Upload file
    $uploadResult = DataProcessor::uploadFile('file');
    if (!$uploadResult['success']) {
        http_response_code(400);
        echo json_encode($uploadResult);
        exit;
    }
    
    // Store in database
    $stmt = $conn->prepare("INSERT INTO uploaded_files (filename, original_filename, file_path, file_type, file_size, status) 
                            VALUES (?, ?, ?, ?, ?, ?)");
    
    if (!$stmt) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Database prepare error: ' . $conn->error]);
        exit;
    }
    
    $fileType = $_FILES['file']['type'];
    $status = 'uploaded';
    
    $stmt->bind_param("ssssbs", 
        $uploadResult['filename'],
        $uploadResult['original_filename'],
        $uploadResult['file_path'],
        $fileType,
        $uploadResult['file_size'],
        $status
    );
    
    if ($stmt->execute()) {
        $fileId = $conn->insert_id;
        
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'File uploaded successfully',
            'file_id' => $fileId,
            'filename' => $uploadResult['original_filename'],
            'file_path' => $uploadResult['file_path']
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'message' => 'Error: ' . $e->getMessage()
    ]);
}

$conn->close();
exit;
