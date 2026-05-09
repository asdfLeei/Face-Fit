<?php
/**
 * API Endpoint: Analyze Data
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/DataAnalyzer.php';
require_once __DIR__ . '/../includes/DataProfiler.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die(json_encode(['success' => false, 'message' => 'Invalid request method']));
}

$input = json_decode(file_get_contents('php://input'), true);
$fileId = $input['file_id'] ?? null;
$useOriginal = $input['use_original'] ?? false;

if (!$fileId) {
    die(json_encode(['success' => false, 'message' => 'File ID required']));
}

try {
    // Get data
    $table = $useOriginal ? 'raw_data' : 'cleaned_data';
    
    if ($useOriginal) {
        $stmt = $conn->prepare("SELECT data FROM raw_data WHERE file_id = ? ORDER BY row_number");
    } else {
        $stmt = $conn->prepare("SELECT cleaned_data as data FROM cleaned_data WHERE file_id = ? ORDER BY row_number");
    }
    
    $stmt->bind_param("i", $fileId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $data = [];
    $headers = [];
    
    while ($row = $result->fetch_assoc()) {
        $rowData = json_decode($row['data'], true);
        if (empty($headers)) {
            $headers = array_keys($rowData);
        }
        $data[] = $rowData;
    }
    $stmt->close();
    
    if (empty($data)) {
        die(json_encode(['success' => false, 'message' => 'No data found']));
    }
    
    // Get profile
    $stmt = $conn->prepare("SELECT column_name, data_type, null_count, unique_count FROM data_profiles WHERE file_id = ?");
    $stmt->bind_param("i", $fileId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $profile = [];
    while ($row = $result->fetch_assoc()) {
        $profile[] = $row;
    }
    $stmt->close();
    
    // Generate insights
    $insights = DataAnalyzer::generateInsights($data, $profile);
    
    // Store insights
    foreach ($insights as $column => $insightData) {
        $stmt = $conn->prepare("INSERT INTO insights (file_id, insight_type, column_name, insight_data) 
                                VALUES (?, ?, ?, ?)");
        $type = 'analysis';
        $insightJson = json_encode($insightData);
        
        $stmt->bind_param("isss", $fileId, $type, $column, $insightJson);
        $stmt->execute();
        $stmt->close();
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Data analyzed successfully',
        'file_id' => $fileId,
        'insights' => $insights,
        'headers' => $headers,
        'row_count' => count($data)
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$conn->close();
?>
