# Dataforge - Data Cleaning & Analytics System

A comprehensive web-based system for data cleaning, profiling, analysis, and visualization. Built with PHP, MySQL, and Bootstrap.

## Features

✅ **Data Input**
- Upload CSV or Excel files
- Automatic file type detection
- Drag-and-drop interface

✅ **Data Profiling**
- Row and column counting
- Data type detection
- Missing value identification
- Basic statistics calculation
- Quality score computation

✅ **Data Cleaning**
- Remove missing values
- Remove duplicate records
- Data type conversion
- Format standardization
- Invalid data filtering

✅ **Data Comparison**
- Side-by-side original vs. cleaned data
- Change highlighting
- Row removal tracking

✅ **Insights Generation**
- Summary statistics
- Frequency analysis
- Distribution analysis
- Outlier detection
- Pattern recognition

✅ **Visualization**
- Bar charts
- Line charts
- Pie charts
- User-selectable variables
- Interactive chart generation

## System Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache with mod_rewrite enabled
- 100MB disk space minimum

## Installation

### Step 1: Download/Extract Files
Extract the project files to your XAMPP htdocs folder:
```
C:\xampp1\htdocs\Dataforge\
```

### Step 2: Create Database

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Create a new database named `dataforge_db`
3. Import the database schema:
   - Go to the SQL tab
   - Copy contents of `config/database.sql`
   - Execute the SQL

Or run this SQL command directly:
```sql
SOURCE C:\xampp1\htdocs\Dataforge\config\database.sql;
```

### Step 3: Update Configuration (if needed)

Edit `config/database.php` if your MySQL credentials are different:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'dataforge_db');
```

### Step 4: Set Folder Permissions

Ensure the `uploads/` folder is writable:
```bash
chmod -R 755 uploads/
```

### Step 5: Start XAMPP

1. Start Apache and MySQL from XAMPP Control Panel
2. Navigate to: `http://localhost/Dataforge/`

## Usage Guide

### Workflow: Upload → Profile → Clean → Analyze → Visualize

#### 1. **Upload Dataset**
- Click the upload area or drag-and-drop
- Supported formats: CSV, XLS, XLSX
- File is automatically processed

#### 2. **Data Profiling**
- System automatically analyzes the dataset
- Shows row/column count, data types, missing values
- Displays quality score

#### 3. **Data Cleaning**
Select cleaning operations:
- **Remove Missing Values**: Removes rows with null/empty cells
- **Remove Duplicates**: Eliminates duplicate records
- **Standardize Formats**: Trims whitespace, converts case

#### 4. **Generate Insights**
Automatic analysis includes:
- Summary statistics for numeric columns
- Frequency analysis for text columns
- Distribution analysis
- Outlier detection

#### 5. **Visualize Data**
Create interactive charts:
- Select chart type (Bar, Line, Pie)
- Choose X-axis and Y-axis variables
- View instantly generated visualization

## API Endpoints

### POST `/api/upload.php`
Upload a new file
```json
Request: FormData with 'file'
Response: { "success": true, "file_id": 1, "filename": "..." }
```

### POST `/api/profile.php`
Profile data and get statistics
```json
Request: { "file_id": 1 }
Response: { "success": true, "rows": 1000, "profile": [...] }
```

### POST `/api/clean.php`
Apply cleaning operations
```json
Request: { 
  "file_id": 1,
  "operations": [
    {"type": "remove_missing", "params": {}},
    {"type": "remove_duplicates", "params": {}}
  ]
}
Response: { "success": true, "cleaned_rows": 950, "operations": [...] }
```

### POST `/api/analyze.php`
Generate insights from data
```json
Request: { "file_id": 1, "use_original": false }
Response: { "success": true, "insights": {...} }
```

### POST `/api/visualize.php`
Generate chart data
```json
Request: {
  "file_id": 1,
  "chart_type": "bar",
  "x_column": "category",
  "y_column": "value"
}
Response: { "success": true, "data": {...} }
```

### POST `/api/getdata.php`
Retrieve data from database
```json
Request: { "file_id": 1, "type": "original", "limit": 100 }
Response: { "success": true, "data": [...] }
```

### POST `/api/files.php`
Get list of uploaded files
```json
Response: { "success": true, "files": [...] }
```

## Database Schema

### Tables

- **uploaded_files**: Metadata for uploaded datasets
- **raw_data**: Original dataset records
- **cleaned_data**: Cleaned dataset records
- **data_profiles**: Column-level statistics
- **cleaning_operations**: Log of cleaning operations
- **insights**: Generated insights and analysis
- **visualizations**: Saved visualization configurations
- **quality_metrics**: Data quality scores

## Project Structure

```
Dataforge/
├── config/
│   ├── database.php          # Database connection
│   └── database.sql          # Database schema
├── includes/
│   ├── DataProcessor.php     # File upload & parsing
│   ├── DataCleaner.php       # Cleaning operations
│   ├── DataProfiler.php      # Data profiling
│   └── DataAnalyzer.php      # Analysis & insights
├── api/
│   ├── upload.php            # Upload endpoint
│   ├── profile.php           # Profile endpoint
│   ├── clean.php             # Clean endpoint
│   ├── analyze.php           # Analysis endpoint
│   ├── visualize.php         # Visualization endpoint
│   ├── getdata.php           # Data retrieval
│   └── files.php             # File list
├── assets/
│   ├── css/
│   │   └── style.css         # Custom styles
│   ├── js/
│   │   └── main.js           # Frontend logic
│   └── lib/                  # External libraries
├── uploads/                  # Uploaded files (writable)
└── index.php                 # Main interface
```

## Key Classes

### DataProcessor
- `uploadFile()`: Handle file upload
- `parseCSV()`: Parse CSV files
- `parseExcel()`: Parse Excel files
- `parseData()`: Unified parsing method

### DataCleaner
- `handleMissingValues()`: Fill or remove missing data
- `removeDuplicates()`: Remove duplicate records
- `convertDataTypes()`: Convert column types
- `standardizeFormats()`: Trim and normalize text
- `removeInvalidData()`: Filter rows by rules

### DataProfiler
- `profileData()`: Generate column profiles
- `detectDataType()`: Auto-detect data types
- `calculateQualityScore()`: Compute data quality

### DataAnalyzer
- `generateInsights()`: Create insights from data
- `analyzeNumeric()`: Statistical analysis
- `analyzeText()`: Text pattern analysis
- `detectOutliers()`: Find outlier values

## Troubleshooting

### Database Connection Error
- Check MySQL is running
- Verify credentials in `config/database.php`
- Ensure `dataforge_db` database exists

### File Upload Failed
- Check `uploads/` folder has write permissions
- Verify file is CSV or Excel format
- Check file size is reasonable

### Chart Not Displaying
- Ensure data is cleaned first
- Select valid X and Y columns
- Try different chart types

### Missing Data Not Removed
- Check the "Remove Missing Values" option is selected
- Verify null values are properly detected
- Check log in database

## License

BAT403 - Foundations of Enterprise Data Management

## Support

For issues or questions, check:
1. Database logs
2. Browser console (F12)
3. File permissions
4. XAMPP error logs

## Future Enhancements

- User authentication
- Data export (CSV, PDF)
- Advanced filtering
- Multi-file comparison
- Machine learning predictions
- Real-time data monitoring
- API rate limiting
- Data encryption

---

**Version**: 1.0.0  
**Last Updated**: 2026  
**Author**: BAT403 Student
