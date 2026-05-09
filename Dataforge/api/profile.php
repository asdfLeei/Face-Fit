<?php
/**
 * API Endpoint: Profile Data
 */

error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/DataProcessor.php';
require_once __DIR__ . '/../includes/DataProfiler.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$fileId = $input['file_id'] ?? null;

if (!$fileId) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'File ID required']);
    exit;
}

try {
    // Get file from database
    $stmt = $conn->prepare("SELECT file_path, original_filename FROM uploaded_files WHERE id = ?");
    if (!$stmt) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
        exit;
    }
    
    $stmt->bind_param("i", $fileId);
    $stmt->execute();
    $result = $stmt->get_result();
    $fileRecord = $result->fetch_assoc();
    $stmt->close();
    
    if (!$fileRecord) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'File not found']);
        exit;
    }
    
    // Check if file exists
    if (!file_exists($fileRecord['file_path'])) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'File path does not exist: ' . $fileRecord['file_path']]);
        exit;
    }
    
    // Parse file
    $ext = pathinfo($fileRecord['file_path'], PATHINFO_EXTENSION);
    $parseResult = DataProcessor::parseData($fileRecord['file_path'], $ext);
    
    if (isset($parseResult['success']) && !$parseResult['success']) {
        http_response_code(400);
        echo json_encode($parseResult);
        exit;
    }
    
    // Profile data
    $profile = DataProfiler::profileData($parseResult['data'], $parseResult['headers'], $conn);
    $qualityScore = DataProfiler::calculateQualityScore($parseResult['data'], $profile);
    
    // Store profile in database
    foreach ($profile as $columnProfile) {
        $stmt = $conn->prepare("INSERT INTO data_profiles (file_id, column_name, data_type, null_count, unique_count, missing_percentage) 
                                VALUES (?, ?, ?, ?, ?, ?)");
        
        if (!$stmt) {
            continue; // Skip on error
        }
        
        $stmt->bind_param("isssii", 
            $fileId,
            $columnProfile['column_name'],
            $columnProfile['data_type'],
            $columnProfile['null_count'],
            $columnProfile['unique_count'],
            $columnProfile['null_percentage']
        );
        $stmt->execute();
        $stmt->close();
    }
    
    // Store raw data
    foreach ($parseResult['data'] as $rowNum => $row) {
        $stmt = $conn->prepare("INSERT INTO raw_data (file_id, row_number, data) VALUES (?, ?, ?)");
        if (!$stmt) continue;
        
        $jsonData = json_encode($row);
        $stmt->bind_param("iss", $fileId, $rowNum, $jsonData);
        $stmt->execute();
        $stmt->close();
    }
    
    // Update file record
    $stmt = $conn->prepare("UPDATE uploaded_files SET rows_count = ?, columns_count = ?, status = ? WHERE id = ?");
    if ($stmt) {
        $status = 'profiled';
        $stmt->bind_param("iisi", $parseResult['rows'], $parseResult['columns'], $status, $fileId);
        $stmt->execute();
        $stmt->close();
    }
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Data profiled successfully',
        'file_id' => $fileId,
        'rows' => $parseResult['rows'],
        'columns' => $parseResult['columns'],
        'headers' => $parseResult['headers'],
        'profile' => $profile,
        'quality_score' => $qualityScore,
        'sample_data' => array_slice($parseResult['data'], 0, 5)
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}

$conn->close();
exit;
