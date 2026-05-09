<?php
/**
 * DataAnalyzer - Generate insights and analysis
 */

class DataAnalyzer {
    
    public static function generateInsights($data, $profile) {
        $insights = [];
        
        foreach ($profile as $column) {
            $columnName = $column['column_name'];
            $columnData = array_column($data, $columnName);
            $columnData = array_filter($columnData, function($v) { return $v !== null && $v !== ''; });
            
            if (empty($columnData)) {
                continue;
            }
            
            $insights[$columnName] = [];
            
            if ($column['data_type'] === 'numeric') {
                $insights[$columnName] = self::analyzeNumeric($columnData, $column);
            } else {
                $insights[$columnName] = self::analyzeText($columnData, $column);
            }
        }
        
        return $insights;
    }
    
    private static function analyzeNumeric($data, $column) {
        $insights = [];
        
        // Summary statistics
        $insights['summary'] = [
            'count' => count($data),
            'min' => min($data),
            'max' => max($data),
            'mean' => round(array_sum($data) / count($data), 2),
            'median' => self::getMedian($data),
            'std_dev' => round(self::getStdDev($data), 2),
        ];
        
        // Trends
        $insights['distribution'] = self::analyzeDistribution($data);
        
        // Outliers
        $insights['outliers'] = self::detectOutliers($data);
        
        return $insights;
    }
    
    private static function analyzeText($data, $column) {
        $insights = [];
        
        // Most frequent values
        $counts = array_count_values($data);
        arsort($counts);
        
        $insights['most_frequent'] = array_slice($counts, 0, 5, true);
        $insights['unique_count'] = count($counts);
        $insights['total_count'] = count($data);
        
        // Pattern analysis
        $insights['patterns'] = self::analyzePatterns($data);
        
        return $insights;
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
    
    private static function getStdDev($array) {
        $mean = array_sum($array) / count($array);
        $variance = 0;
        
        foreach ($array as $value) {
            $variance += pow($value - $mean, 2);
        }
        
        $variance /= count($array);
        return sqrt($variance);
    }
    
    private static function analyzeDistribution($data) {
        $min = min($data);
        $max = max($data);
        $range = $max - $min;
        $quartile = $range / 4;
        
        $distribution = [
            'q1' => round($min + $quartile, 2),
            'q2' => round($min + $quartile * 2, 2),
            'q3' => round($min + $quartile * 3, 2),
            'q4' => round($max, 2),
        ];
        
        return $distribution;
    }
    
    private static function detectOutliers($data) {
        $q1 = self::getQuartile($data, 0.25);
        $q3 = self::getQuartile($data, 0.75);
        $iqr = $q3 - $q1;
        
        $lowerBound = $q1 - (1.5 * $iqr);
        $upperBound = $q3 + (1.5 * $iqr);
        
        $outliers = [];
        foreach ($data as $value) {
            if ($value < $lowerBound || $value > $upperBound) {
                $outliers[] = $value;
            }
        }
        
        return [
            'count' => count($outliers),
            'percentage' => round((count($outliers) / count($data)) * 100, 2),
            'lower_bound' => round($lowerBound, 2),
            'upper_bound' => round($upperBound, 2),
        ];
    }
    
    private static function getQuartile($array, $position) {
        sort($array);
        $count = count($array);
        $index = ceil($count * $position) - 1;
        return $array[$index];
    }
    
    private static function analyzePatterns($data) {
        $patterns = [];
        
        // Email pattern
        $emailCount = 0;
        foreach ($data as $value) {
            if (filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $emailCount++;
            }
        }
        if ($emailCount > 0) {
            $patterns['email'] = $emailCount;
        }
        
        // Phone pattern
        $phoneCount = 0;
        foreach ($data as $value) {
            if (preg_match('/^[+]?[(]?[0-9]{3}[)]?[-\s.]?[0-9]{3}[-\s.]?[0-9]{4,6}$/', $value)) {
                $phoneCount++;
            }
        }
        if ($phoneCount > 0) {
            $patterns['phone'] = $phoneCount;
        }
        
        return $patterns;
    }
}
?>
