# Dataforge - Developer Documentation

## Architecture Overview

Dataforge follows a clean MVC-inspired architecture with separation of concerns:

```
                    ┌─────────────────┐
                    │  HTML/CSS/JS    │
                    │   (Frontend)    │
                    └────────┬────────┘
                             │
                             ▼
                    ┌─────────────────┐
                    │   API Layer     │
                    │  (api/*.php)    │
                    └────────┬────────┘
                             │
                ┌────────────┼────────────┐
                ▼            ▼            ▼
         ┌──────────┐  ┌──────────┐ ┌──────────┐
         │ Business │  │   Data   │ │Database  │
         │  Logic   │  │ Classes  │ │(MySQL)   │
         │          │  │          │ │          │
         └──────────┘  └──────────┘ └──────────┘
```

## Code Flow

### 1. File Upload Flow
```
Browser Upload
    ↓
index.html (main.js)
    ↓
api/upload.php
    ↓
DataProcessor::uploadFile()
    ↓
Move file → Save metadata → Database
    ↓
Return file_id
```

### 2. Data Processing Flow
```
Profile Data
    ↓
api/profile.php
    ↓
DataProcessor::parseData()
    ↓
DataProfiler::profileData()
    ↓
Store in raw_data & data_profiles tables
    ↓
Return profile statistics
```

### 3. Cleaning Flow
```
Apply Operations
    ↓
api/clean.php
    ↓
For each operation:
  - DataCleaner::handleMissingValues()
  - DataCleaner::removeDuplicates()
  - DataCleaner::convertDataTypes()
    ↓
Store in cleaned_data table
    ↓
Return statistics
```

## Class Documentation

### DataProcessor
Handles file I/O operations and parsing.

**Methods:**
```php
// Static method - Upload file and save to disk
uploadFile($fieldName) : array

// Parse CSV files
parseCSV($filePath) : array

// Parse Excel files (XLS/XLSX)
parseExcel($filePath) : array

// Unified parsing method
parseData($filePath, $fileType) : array
```

**Example:**
```php
$upload = DataProcessor::uploadFile('file');
$data = DataProcessor::parseData($upload['file_path'], 'csv');
```

### DataCleaner
Provides data cleaning operations.

**Methods:**
```php
// Handle missing values
handleMissingValues($data, $headers, $method) : array
// Methods: 'remove', 'fill_zero', 'fill_mean'

// Remove duplicate records
removeDuplicates($data, $subset) : array

// Convert data types
convertDataTypes($data, $headers, $conversions) : array
// Types: 'integer', 'float', 'string', 'boolean', 'date'

// Standardize text formats
standardizeFormats($data, $headers, $format) : array
// Formats: 'trim', 'lowercase', 'uppercase', 'capitalize'

// Remove invalid rows by rules
removeInvalidData($data, $headers, $rules) : array
// Rules: min, max, pattern
```

**Example:**
```php
$result = DataCleaner::handleMissingValues($data, $headers, 'remove');
$cleaned = $result['cleaned_data'];
$changes = $result['changes'];
```

### DataProfiler
Analyzes data structure and statistics.

**Methods:**
```php
// Generate column profiles
profileData($data, $headers, $conn) : array

// Detect column data type
detectDataType($values) : string

// Calculate data quality score
calculateQualityScore($data, $profile) : float
```

**Example:**
```php
$profile = DataProfiler::profileData($data, $headers, $conn);
$quality = DataProfiler::calculateQualityScore($data, $profile);
```

### DataAnalyzer
Generates insights and statistics.

**Methods:**
```php
// Generate insights for all columns
generateInsights($data, $profile) : array
```

**Example:**
```php
$insights = DataAnalyzer::generateInsights($data, $profile);
// Returns: [
//   'column_name' => [
//     'summary' => [...],
//     'distribution' => [...],
//     'outliers' => [...]
//   ]
// ]
```

## Database Schema Details

### uploaded_files
```sql
id             INT PRIMARY KEY AUTO_INCREMENT
filename       VARCHAR(255) UNIQUE
original_filename VARCHAR(255)
file_path      VARCHAR(500)
file_type      VARCHAR(50)
file_size      BIGINT
rows_count     INT
columns_count  INT
upload_date    TIMESTAMP
status         VARCHAR(50) -- 'uploaded', 'profiled', 'cleaned'
```

### raw_data
```sql
id         BIGINT PRIMARY KEY AUTO_INCREMENT
file_id    INT FOREIGN KEY
row_number INT
data       JSON -- Complete row as JSON
created_at TIMESTAMP
```

### cleaned_data
```sql
id             BIGINT PRIMARY KEY AUTO_INCREMENT
file_id        INT FOREIGN KEY
row_number     INT
original_data  JSON
cleaned_data   JSON
changes_made   JSON
created_at     TIMESTAMP
```

### data_profiles
```sql
id               INT PRIMARY KEY AUTO_INCREMENT
file_id          INT FOREIGN KEY
column_name      VARCHAR(255)
data_type        VARCHAR(50)
null_count       INT
unique_count     INT
missing_percentage DECIMAL(5,2)
top_values       JSON -- For text columns
```

## API Response Format

All API endpoints follow this standard:

```json
{
  "success": true|false,
  "message": "Description",
  "data": {}
}
```

**Error Response:**
```json
{
  "success": false,
  "message": "Error description"
}
```

## Frontend Architecture

### Main UI Components

1. **Step Indicator**
   - Shows workflow progress
   - Steps: Upload → Profile → Clean → Analyze → Visualize

2. **Upload Area**
   - Drag-and-drop support
   - File validation

3. **Profile Display**
   - Statistics cards
   - Column details table

4. **Cleaning Interface**
   - Operation checkboxes
   - Progress feedback

5. **Analysis Display**
   - Insights cards
   - Statistics display

6. **Visualization**
   - Chart type selector
   - Column selectors
   - Chart.js integration

### JavaScript Functions

```javascript
// File Upload
handleFileUpload(file)
setupUploadArea()

// Data Processing
profileData()
startCleaning()
startAnalysis()
generateChart()

// UI Display
displayProfile(response)
displayCleaningResults(response)
displayAnalysis(response)
displayChart(response)
displayTable(tableId, data, headers)

// Utilities
showLoading(show)
showStatus(type, message)
updateStepStatus(step)
populateVisualizationSelects(headers)
```

## Adding New Cleaning Operations

To add a new cleaning operation:

1. **Add method to DataCleaner:**
```php
public static function myCleaningOperation($data, $headers, $params) {
    $cleaned = [];
    $changes = [];
    
    foreach ($data as $rowNum => $row) {
        // Your logic here
    }
    
    return [
        'cleaned_data' => $cleaned,
        'changes' => $changes,
        'rows_affected' => count($changes)
    ];
}
```

2. **Update api/clean.php:**
```php
case 'my_operation':
    $result = DataCleaner::myCleaningOperation($data, $headers, $params);
    $data = $result['cleaned_data'];
    break;
```

3. **Update index.php:**
```html
<div class="form-check mb-2">
    <input class="form-check-input" type="checkbox" id="myOperation">
    <label class="form-check-label">My Operation</label>
</div>
```

4. **Update main.js:**
```javascript
if ($('#myOperation').is(':checked')) {
    operations.push({ type: 'my_operation', params: {} });
}
```

## Adding New Chart Types

1. **Update api/visualize.php:**
```php
case 'scatter':
    $chartData = generateScatterChart($data, $xColumn, $yColumn);
    break;
```

2. **Add function:**
```php
function generateScatterChart($data, $xColumn, $yColumn) {
    // Generate data for scatter plot
}
```

3. **Update index.php:**
```html
<option value="scatter">Scatter Plot</option>
```

## Performance Considerations

### Large Dataset Handling
- Limit dataset to 50,000 rows for visualization
- Paginate table display (show 100 rows at a time)
- Use database indexes on frequently queried columns

### Query Optimization
```sql
-- Add indexes
CREATE INDEX idx_file_id ON raw_data(file_id);
CREATE INDEX idx_created_at ON uploaded_files(upload_date);
```

### JavaScript Optimization
- Use event delegation for dynamic content
- Lazy-load data tables
- Debounce API calls on user input

## Security Considerations

1. **Input Validation**
   - Validate file types
   - Sanitize JSON input
   - Check file sizes

2. **SQL Injection Prevention**
   - Use prepared statements (✓ Already implemented)
   - Validate data types

3. **File Upload Security**
   - Store uploads outside web root if possible
   - Validate MIME types
   - Implement virus scanning for production

4. **Session Security**
   - Add authentication layer for production
   - Implement CSRF protection
   - Rate limiting on API endpoints

## Testing

### Manual Testing Checklist
- [ ] Upload CSV file
- [ ] Upload Excel file
- [ ] Verify data profiling
- [ ] Test each cleaning operation
- [ ] Verify analysis generation
- [ ] Test all chart types
- [ ] Test with large datasets (1MB+)
- [ ] Test with special characters in data
- [ ] Test with missing values
- [ ] Test with invalid data

### Unit Testing (Future)
```php
class DataCleanerTest {
    public function testRemoveDuplicates() {
        // Test implementation
    }
}
```

## Common Issues & Solutions

### Issue: Character Encoding Problems
**Solution:** Set UTF-8 in database and PHP headers
```php
header('Content-Type: application/json; charset=utf-8');
$conn->set_charset("utf8");
```

### Issue: Large File Upload Fails
**Solution:** Increase PHP limits in php.ini
```ini
upload_max_filesize = 100M
post_max_size = 100M
```

### Issue: Analysis Runs Slowly
**Solution:** Add database indexes and limit data size
```sql
CREATE INDEX idx_file_id ON raw_data(file_id);
```

## Future Enhancements

1. **User Authentication**
   - Login system
   - User-specific data isolation
   - Usage tracking

2. **Advanced Analytics**
   - Machine learning integration
   - Predictive analysis
   - Anomaly detection

3. **Export Features**
   - CSV/Excel export
   - PDF reports
   - JSON API

4. **Performance**
   - Data caching
   - Async processing
   - Background jobs

5. **Collaboration**
   - Multi-user projects
   - Comments and notes
   - Version control

---

**Last Updated:** 2026
**Version:** 1.0.0
