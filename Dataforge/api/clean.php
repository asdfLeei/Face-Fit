<?php
/**
 * API Endpoint: Clean Data
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/DataProcessor.php';
require_once __DIR__ . '/../includes/DataCleaner.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die(json_encode(['success' => false, 'message' => 'Invalid request method']));
}

$input = json_decode(file_get_contents('php://input'), true);
$fileId = $input['file_id'] ?? null;
$operations = $input['operations'] ?? [];

if (!$fileId) {
    die(json_encode(['success' => false, 'message' => 'File ID required']));
}

try {
    // Get raw data
    $stmt = $conn->prepare("SELECT data FROM raw_data WHERE file_id = ? ORDER BY row_number");
    $stmt->bind_param("i", $fileId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $data = [];
    $headers = [];
    $rowNum = 0;
    
    while ($row = $result->fetch_assoc()) {
        $rowData = json_decode($row['data'], true);
        if ($rowNum === 0) {
            $headers = array_keys($rowData);
        }
        $data[] = $rowData;
        $rowNum++;
    }
    $stmt->close();
    
    if (empty($data)) {
        die(json_encode(['success' => false, 'message' => 'No data found']));
    }
    
    $originalData = $data;
    $totalChanges = [];
    
    // Apply cleaning operations
    foreach ($operations as $operation) {
        $type = $operation['type'] ?? null;
        $params = $operation['params'] ?? [];
        
        switch ($type) {
            case 'remove_missing':
                $result = DataCleaner::handleMissingValues($data, $headers, 'remove');
                $data = $result['cleaned_data'];
                $totalChanges[] = ['operation' => 'remove_missing', 'affected' => $result['rows_affected']];
                break;
                
            case 'fill_zero':
                $result = DataCleaner::handleMissingValues($data, $headers, 'fill_zero');
                $data = $result['cleaned_data'];
                $totalChanges[] = ['operation' => 'fill_zero', 'affected' => $result['rows_affected']];
                break;
                
            case 'remove_duplicates':
                $result = DataCleaner::removeDuplicates($data);
                $data = $result['cleaned_data'];
                $totalChanges[] = ['operation' => 'remove_duplicates', 'affected' => $result['rows_affected']];
                break;
                
            case 'convert_types':
                $result = DataCleaner::convertDataTypes($data, $headers, $params['conversions'] ?? []);
                $data = $result['cleaned_data'];
                $totalChanges[] = ['operation' => 'convert_types', 'affected' => $result['rows_affected']];
                break;
                
            case 'standardize':
                $result = DataCleaner::standardizeFormats($data, $headers, $params['format'] ?? 'trim');
                $data = $result['cleaned_data'];
                $totalChanges[] = ['operation' => 'standardize', 'affected' => $result['rows_affected']];
                break;
                
            case 'remove_invalid':
                $result = DataCleaner::removeInvalidData($data, $headers, $params['rules'] ?? []);
                $data = $result['cleaned_data'];
                $totalChanges[] = ['operation' => 'remove_invalid', 'affected' => $result['rows_affected']];
                break;
        }
        
        // Store operation in database
        $stmt = $conn->prepare("INSERT INTO cleaning_operations (file_id, operation_type, operation_details, rows_affected) 
                                VALUES (?, ?, ?, ?)");
        $opDetails = json_encode($params);
        $affected = $totalChanges[count($totalChanges)-1]['affected'];
        $stmt->bind_param("issi", $fileId, $type, $opDetails, $affected);
        $stmt->execute();
        $stmt->close();
    }
    
    // Store cleaned data
    foreach ($data as $rowNum => $row) {
        $original = $originalData[$rowNum] ?? null;
        $jsonCleaned = json_encode($row);
        $jsonOriginal = json_encode($original);
        
        $stmt = $conn->prepare("INSERT INTO cleaned_data (file_id, row_number, original_data, cleaned_data) 
                                VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $fileId, $rowNum, $jsonOriginal, $jsonCleaned);
        $stmt->execute();
        $stmt->close();
    }
    
    // Update file status
    $stmt = $conn->prepare("UPDATE uploaded_files SET rows_count = ?, status = ? WHERE id = ?");
    $rowCount = count($data);
    $status = 'cleaned';
    $stmt->bind_param("isi", $rowCount, $status, $fileId);
    $stmt->execute();
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'message' => 'Data cleaned successfully',
        'file_id' => $fileId,
        'original_rows' => count($originalData),
        'cleaned_rows' => count($data),
        'rows_removed' => count($originalData) - count($data),
        'operations' => $totalChanges,
        'sample_cleaned_data' => array_slice($data, 0, 5)
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$conn->close();
?>
