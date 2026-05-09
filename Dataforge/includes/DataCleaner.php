<?php
/**
 * DataCleaner - Handle data cleaning operations
 */

class DataCleaner {
    
    /**
     * Handle missing values
     */
    public static function handleMissingValues($data, $headers, $method = 'remove') {
        $cleaned = [];
        $changes = [];
        
        foreach ($data as $rowNum => $row) {
            $missingCols = [];
            
            // Detect missing values
            foreach ($headers as $header) {
                $value = $row[$header] ?? null;
                if ($value === null || $value === '' || trim($value) === '') {
                    $missingCols[] = $header;
                }
            }
            
            if (empty($missingCols)) {
                $cleaned[] = $row;
            } else {
                if ($method === 'remove') {
                    $changes[$rowNum] = ['action' => 'removed', 'reason' => 'missing_values', 'columns' => $missingCols];
                } elseif ($method === 'fill_mean') {
                    $row = self::fillWithMean($row, $headers, $missingCols);
                    $cleaned[] = $row;
                    $changes[$rowNum] = ['action' => 'filled', 'columns' => $missingCols];
                } elseif ($method === 'fill_zero') {
                    foreach ($missingCols as $col) {
                        $row[$col] = 0;
                    }
                    $cleaned[] = $row;
                    $changes[$rowNum] = ['action' => 'filled_with_zero', 'columns' => $missingCols];
                }
            }
        }
        
        return [
            'cleaned_data' => $cleaned,
            'changes' => $changes,
            'rows_affected' => count($changes)
        ];
    }
    
    /**
     * Remove duplicate rows
     */
    public static function removeDuplicates($data, $subset = null) {
        $cleaned = [];
        $seen = [];
        $changes = [];
        $rowNum = 0;
        
        foreach ($data as $originalRowNum => $row) {
            $key = md5(json_encode($row));
            
            if (!isset($seen[$key])) {
                $seen[$key] = true;
                $cleaned[] = $row;
            } else {
                $changes[$originalRowNum] = ['action' => 'removed_duplicate'];
            }
            $rowNum++;
        }
        
        return [
            'cleaned_data' => $cleaned,
            'changes' => $changes,
            'rows_affected' => count($changes)
        ];
    }
    
    /**
     * Convert data types
     */
    public static function convertDataTypes($data, $headers, $conversions = []) {
        $cleaned = [];
        $changes = [];
        
        foreach ($data as $rowNum => $row) {
            $rowChanges = [];
            
            foreach ($headers as $header) {
                $value = $row[$header] ?? null;
                
                if (isset($conversions[$header])) {
                    $targetType = $conversions[$header];
                    $original = $value;
                    
                    switch ($targetType) {
                        case 'integer':
                            $value = intval($value);
                            break;
                        case 'float':
                            $value = floatval($value);
                            break;
                        case 'string':
                            $value = strval($value);
                            break;
                        case 'boolean':
                            $value = filter_var($value, FILTER_VALIDATE_BOOLEAN);
                            break;
                        case 'date':
                            $value = date('Y-m-d', strtotime($value));
                            break;
                    }
                    
                    if ($original !== $value) {
                        $rowChanges[$header] = [
                            'original' => $original,
                            'converted' => $value,
                            'type' => $targetType
                        ];
                    }
                    $row[$header] = $value;
                }
            }
            
            $cleaned[] = $row;
            if (!empty($rowChanges)) {
                $changes[$rowNum] = $rowChanges;
            }
        }
        
        return [
            'cleaned_data' => $cleaned,
            'changes' => $changes,
            'rows_affected' => count($changes)
        ];
    }
    
    /**
     * Standardize formats (trim, lowercase, etc.)
     */
    public static function standardizeFormats($data, $headers, $format = 'trim') {
        $cleaned = [];
        $changes = [];
        
        foreach ($data as $rowNum => $row) {
            $rowChanges = [];
            
            foreach ($headers as $header) {
                $value = $row[$header] ?? '';
                $original = $value;
                
                switch ($format) {
                    case 'trim':
                        $value = trim($value);
                        break;
                    case 'lowercase':
                        $value = strtolower(trim($value));
                        break;
                    case 'uppercase':
                        $value = strtoupper(trim($value));
                        break;
                    case 'capitalize':
                        $value = ucfirst(strtolower(trim($value)));
                        break;
                }
                
                if ($original !== $value) {
                    $rowChanges[$header] = [
                        'original' => $original,
                        'standardized' => $value
                    ];
                    $row[$header] = $value;
                }
            }
            
            $cleaned[] = $row;
            if (!empty($rowChanges)) {
                $changes[$rowNum] = $rowChanges;
            }
        }
        
        return [
            'cleaned_data' => $cleaned,
            'changes' => $changes,
            'rows_affected' => count($changes)
        ];
    }
    
    /**
     * Remove invalid/outlier data
     */
    public static function removeInvalidData($data, $headers, $rules = []) {
        $cleaned = [];
        $changes = [];
        
        foreach ($data as $rowNum => $row) {
            $isValid = true;
            $reasons = [];
            
            foreach ($rules as $column => $rule) {
                $value = $row[$column] ?? null;
                
                // Range check
                if (isset($rule['min']) && $value < $rule['min']) {
                    $isValid = false;
                    $reasons[] = $column . ' below minimum';
                }
                if (isset($rule['max']) && $value > $rule['max']) {
                    $isValid = false;
                    $reasons[] = $column . ' above maximum';
                }
                
                // Pattern match
                if (isset($rule['pattern']) && !preg_match($rule['pattern'], $value)) {
                    $isValid = false;
                    $reasons[] = $column . ' does not match pattern';
                }
            }
            
            if ($isValid) {
                $cleaned[] = $row;
            } else {
                $changes[$rowNum] = ['action' => 'removed', 'reasons' => $reasons];
            }
        }
        
        return [
            'cleaned_data' => $cleaned,
            'changes' => $changes,
            'rows_affected' => count($changes)
        ];
    }
    
    /**
     * Fill missing values with mean (for numeric columns)
     */
    private static function fillWithMean($row, $headers, $missingCols) {
        // This is a simplified version - in production, calculate mean from full dataset
        foreach ($missingCols as $col) {
            $row[$col] = 0; // Placeholder
        }
        return $row;
    }
}
?>
