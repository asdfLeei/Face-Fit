<?php
/**
 * API Endpoint: Get File Data
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die(json_encode(['success' => false, 'message' => 'Invalid request method']));
}

$input = json_decode(file_get_contents('php://input'), true);
$fileId = $input['file_id'] ?? null;
$dataType = $input['type'] ?? 'original';
$limit = $input['limit'] ?? 100;
$offset = $input['offset'] ?? 0;

if (!$fileId) {
    die(json_encode(['success' => false, 'message' => 'File ID required']));
}

try {
    if ($dataType === 'comparison') {
        // Get both original and cleaned data
        $stmt = $conn->prepare("SELECT original_data, cleaned_data FROM cleaned_data WHERE file_id = ? LIMIT ? OFFSET ?");
        $stmt->bind_param("iii", $fileId, $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $comparison = [];
        while ($row = $result->fetch_assoc()) {
            $comparison[] = [
                'original' => json_decode($row['original_data'], true),
                'cleaned' => json_decode($row['cleaned_data'], true)
            ];
        }
        $stmt->close();
        
        echo json_encode([
            'success' => true,
            'type' => 'comparison',
            'data' => $comparison
        ]);
    } else {
        // Get original data
        $stmt = $conn->prepare("SELECT data FROM raw_data WHERE file_id = ? LIMIT ? OFFSET ?");
        $stmt->bind_param("iii", $fileId, $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = json_decode($row['data'], true);
        }
        $stmt->close();
        
        echo json_encode([
            'success' => true,
            'type' => 'original',
            'data' => $data
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$conn->close();
?>
