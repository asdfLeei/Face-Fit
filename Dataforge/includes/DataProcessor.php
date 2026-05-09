<?php
/**
 * DataProcessor - Handle file uploads and data parsing
 */

class DataProcessor {
    
    public static function uploadFile($file) {
        $uploadDir = __DIR__ . '/../uploads/';
        
        // Ensure directory exists
        if (!is_dir($uploadDir)) {
            if (!@mkdir($uploadDir, 0755, true)) {
                return [
                    'success' => false,
                    'message' => 'Failed to create uploads directory'
                ];
            }
        }
        
        // Check if directory is writable
        if (!is_writable($uploadDir)) {
            return [
                'success' => false,
                'message' => 'Uploads directory is not writable'
            ];
        }
        
        // Validate file type
        $fileType = $_FILES[$file]['type'];
        $fileName = $_FILES[$file]['name'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        // Check file extension (more reliable than MIME type)
        $allowedExtensions = ['csv', 'xls', 'xlsx'];
        if (!in_array($fileExt, $allowedExtensions)) {
            return [
                'success' => false,
                'message' => 'Invalid file type. Only CSV and Excel files allowed. Got: ' . $fileExt
            ];
        }
        
        // Check if file actually exists
        if (!is_uploaded_file($_FILES[$file]['tmp_name'])) {
            return [
                'success' => false,
                'message' => 'File upload verification failed'
            ];
        }
        
        // Create unique filename
        $newFilename = 'dataset_' . uniqid() . '_' . time() . '.' . $fileExt;
        $filePath = $uploadDir . $newFilename;
        
        // Move uploaded file
        if (!move_uploaded_file($_FILES[$file]['tmp_name'], $filePath)) {
            return [
                'success' => false,
                'message' => 'Failed to save uploaded file'
            ];
        }
        
        // Verify file exists
        if (!file_exists($filePath)) {
            return [
                'success' => false,
                'message' => 'File was not saved correctly'
            ];
        }
        
        return [
            'success' => true,
            'filename' => $newFilename,
            'original_filename' => $_FILES[$file]['name'],
            'file_path' => $filePath,
            'file_size' => $_FILES[$file]['size']
        ];
    }
    
    public static function parseCSV($filePath) {
        if (!file_exists($filePath)) {
            return [
                'success' => false,
                'message' => 'File not found'
            ];
        }
        
        $data = [];
        $headers = [];
        $row = 0;
        
        if (($file = fopen($filePath, 'r')) !== FALSE) {
            while (($line = fgetcsv($file)) !== FALSE) {
                if ($row === 0) {
                    $headers = array_map('trim', $line);
                } else {
                    $record = [];
                    foreach ($headers as $index => $header) {
                        $value = isset($line[$index]) ? trim($line[$index]) : null;
                        $record[$header] = empty($value) ? null : $value;
                    }
                    $data[] = $record;
                }
                $row++;
            }
            fclose($file);
        } else {
            return [
                'success' => false,
                'message' => 'Failed to open CSV file'
            ];
        }
        
        return [
            'headers' => $headers,
            'data' => $data,
            'rows' => count($data),
            'columns' => count($headers)
        ];
    }
    
    public static function parseExcel($filePath) {
        if (!file_exists($filePath)) {
            return [
                'success' => false,
                'message' => 'File not found'
            ];
        }
        
        // Simple approach: treat as CSV first
        // Full Excel support would require PHPExcel library
        try {
            $data = [];
            $headers = [];
            
            // For now, return an error for Excel files
            // In production, integrate PHPOffice/PhpSpreadsheet
            return [
                'success' => false,
                'message' => 'Excel support requires additional setup. Please use CSV files for now.'
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error parsing Excel file: ' . $e->getMessage()
            ];
        }
    }
    
    public static function parseData($filePath, $fileType) {
        if (!file_exists($filePath)) {
            return [
                'success' => false,
                'message' => 'File not found: ' . $filePath
            ];
        }
        
        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        
        if ($ext === 'csv') {
            return self::parseCSV($filePath);
        } elseif (in_array($ext, ['xls', 'xlsx'])) {
            return self::parseExcel($filePath);
        }
        
        return [
            'success' => false,
            'message' => 'Unsupported file type: ' . $ext
        ];
    }
}
