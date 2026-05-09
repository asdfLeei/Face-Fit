<?php
/**
 * API Endpoint: Get Visualization Data
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die(json_encode(['success' => false, 'message' => 'Invalid request method']));
}

$input = json_decode(file_get_contents('php://input'), true);
$fileId = $input['file_id'] ?? null;
$chartType = $input['chart_type'] ?? null;
$xColumn = $input['x_column'] ?? null;
$yColumn = $input['y_column'] ?? null;
$useCleaned = $input['use_cleaned'] ?? true;

if (!$fileId) {
    die(json_encode(['success' => false, 'message' => 'File ID required']));
}

try {
    // Get data
    $table = $useCleaned ? 'cleaned_data' : 'raw_data';
    $dataColumn = $useCleaned ? 'cleaned_data' : 'data';
    
    $stmt = $conn->prepare("SELECT $dataColumn as data FROM $table WHERE file_id = ? ORDER BY row_number LIMIT 1000");
    $stmt->bind_param("i", $fileId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = json_decode($row['data'], true);
    }
    $stmt->close();
    
    if (empty($data)) {
        die(json_encode(['success' => false, 'message' => 'No data found']));
    }
    
    $chartData = [];
    
    switch ($chartType) {
        case 'bar':
            $chartData = generateBarChart($data, $xColumn, $yColumn);
            break;
        case 'line':
            $chartData = generateLineChart($data, $xColumn, $yColumn);
            break;
        case 'pie':
            $chartData = generatePieChart($data, $xColumn);
            break;
    }
    
    // Store visualization config
    $stmt = $conn->prepare("INSERT INTO visualizations (file_id, visualization_type, x_column, y_column, config) 
                            VALUES (?, ?, ?, ?, ?)");
    $config = json_encode($chartData);
    $stmt->bind_param("issss", $fileId, $chartType, $xColumn, $yColumn, $config);
    $stmt->execute();
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'chart_type' => $chartType,
        'data' => $chartData
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

function generateBarChart($data, $xColumn, $yColumn) {
    $labels = [];
    $values = [];
    $aggregated = [];
    
    foreach ($data as $row) {
        $x = $row[$xColumn] ?? 'Unknown';
        $y = $row[$yColumn] ?? 0;
        
        if (!isset($aggregated[$x])) {
            $aggregated[$x] = 0;
        }
        $aggregated[$x] += is_numeric($y) ? $y : 0;
    }
    
    foreach ($aggregated as $label => $value) {
        $labels[] = $label;
        $values[] = $value;
    }
    
    return [
        'labels' => $labels,
        'datasets' => [[
            'label' => $yColumn,
            'data' => $values,
            'backgroundColor' => 'rgba(75, 192, 192, 0.6)',
            'borderColor' => 'rgba(75, 192, 192, 1)',
            'borderWidth' => 1
        ]]
    ];
}

function generateLineChart($data, $xColumn, $yColumn) {
    $labels = [];
    $values = [];
    
    foreach (array_slice($data, 0, 50) as $row) {
        $labels[] = $row[$xColumn] ?? 'Unknown';
        $values[] = is_numeric($row[$yColumn] ?? 0) ? $row[$yColumn] : 0;
    }
    
    return [
        'labels' => $labels,
        'datasets' => [[
            'label' => $yColumn,
            'data' => $values,
            'borderColor' => 'rgba(153, 102, 255, 1)',
            'backgroundColor' => 'rgba(153, 102, 255, 0.1)',
            'tension' => 0.1,
            'borderWidth' => 2
        ]]
    ];
}

function generatePieChart($data, $column) {
    $counts = [];
    
    foreach ($data as $row) {
        $value = $row[$column] ?? 'Unknown';
        if (!isset($counts[$value])) {
            $counts[$value] = 0;
        }
        $counts[$value]++;
    }
    
    $labels = array_keys($counts);
    $values = array_values($counts);
    
    $colors = [
        'rgba(255, 99, 132, 0.6)',
        'rgba(54, 162, 235, 0.6)',
        'rgba(255, 206, 86, 0.6)',
        'rgba(75, 192, 192, 0.6)',
        'rgba(153, 102, 255, 0.6)',
        'rgba(255, 159, 64, 0.6)',
    ];
    
    return [
        'labels' => $labels,
        'datasets' => [[
            'data' => $values,
            'backgroundColor' => array_slice($colors, 0, count($values)),
            'borderColor' => array_map(function($c) {
                return str_replace('0.6', '1', $c);
            }, array_slice($colors, 0, count($values))),
            'borderWidth' => 1
        ]]
    ];
}

$conn->close();
?>
