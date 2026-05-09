<?php
/**
 * API Endpoint: Get File List
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';

try {
    $stmt = $conn->prepare("SELECT id, original_filename, rows_count, columns_count, upload_date, status FROM uploaded_files ORDER BY upload_date DESC");
    $stmt->execute();
    $result = $stmt->get_result();
    
    $files = [];
    while ($row = $result->fetch_assoc()) {
        $files[] = $row;
    }
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'files' => $files
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$conn->close();
?>
