<?php
/**
 * DataProfiler - Generate data profile and statistics
 */

class DataProfiler {
    
    public static function profileData($data, $headers, $conn) {
        $profile = [];
        
        foreach ($headers as $header) {
            $columnData = [];
            $nullCount = 0;
            
            foreach ($data as $row) {
                $value = $row[$header] ?? null;
                if ($value === null || trim($value) === '') {
                    $nullCount++;
                } else {
                    $columnData[] = $value;
                }
            }
            
            $columnProfile = [
                'column_name' => $header,
                'data_type' => self::detectDataType($columnData),
                'null_count' => $nullCount,
                'null_percentage' => round(($nullCount / count($data)) * 100, 2),
                'unique_count' => count(array_unique($columnData)),
                'total_rows' => count($data),
            ];
            
            // Statistics based on data type
            if ($columnProfile['data_type'] === 'numeric') {
                $columnProfile['min_value'] = min($columnData);
                $columnProfile['max_value'] = max($columnData);
                $columnProfile['average_value'] = round(array_sum($columnData) / count($columnData), 2);
                $columnProfile['median_value'] = self::getMedian($columnData);
            } else {
                $columnProfile['top_values'] = self::getTopValues($columnData, 5);
            }
            
            $profile[] = $columnProfile;
        }
        
        return $profile;
    }
    
    public static function detectDataType($values) {
        if (empty($values)) {
            return 'unknown';
        }
        
        $numericCount = 0;
        $dateCount = 0;
        $booleanCount = 0;
        
        foreach ($values as $value) {
            $value = trim($value);
            
            if (is_numeric($value)) {
                $numericCount++;
            }
            
            if (self::isDate($value)) {
                $dateCount++;
            }
            
            if (in_array(strtolower($value), ['true', 'false', 'yes', 'no', '0', '1'])) {
                $booleanCount++;
            }
        }
        
        $total = count($values);
        
        if ($numericCount / $total > 0.9) {
            return 'numeric';
        }
        if ($dateCount / $total > 0.9) {
            return 'date';
        }
        if ($booleanCount / $total > 0.9) {
            return 'boolean';
        }
        
        return 'text';
    }
    
    private static function isDate($value) {
        $time = strtotime($value);
        return $time !== false;
    }
    
    private static function getMedian($array) {
        sort($array);
        $count = count($array);
        $middle = floor($count / 2);
        
        if ($count % 2 === 0) {
            return ($array[$middle - 1] + $array[$middle]) / 2;
        }
        
        return $array[$middle];
    }
    
    private static function getTopValues($array, $limit = 5) {
        $counts = array_count_values($array);
        arsort($counts);
        return array_slice($counts, 0, $limit, true);
    }
    
    public static function calculateQualityScore($data, $profile) {
        $totalRows = count($data);
        $totalColumns = count($profile);
        $totalCells = $totalRows * $totalColumns;
        
        $nullCells = 0;
        $duplicateRows = 0;
        
        foreach ($profile as $column) {
            $nullCells += $column['null_count'];
        }
        
        // Calculate quality score (0-100)
        $completeness = ($totalCells - $nullCells) / $totalCells * 100;
        $uniqueness = (($totalRows - $duplicateRows) / $totalRows) * 100;
        
        $qualityScore = ($completeness * 0.6) + ($uniqueness * 0.4);
        
        return round($qualityScore, 2);
    }
}
?>
