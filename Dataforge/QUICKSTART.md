# Quick Start Guide - Dataforge

Get up and running with Dataforge in 5 minutes!

## ⚡ 30-Second Setup

1. **Open Setup Wizard**
   ```
   http://localhost/Dataforge/setup.php
   ```

2. **Follow the prompts** (automatic database creation)

3. **Access Dashboard**
   ```
   http://localhost/Dataforge/
   ```

Done! ✓

## 📋 Quick Workflow

### Step 1: Upload Data (30 seconds)
- Drag-and-drop a CSV file onto the upload area
- Or click to browse and select a file
- Supported: CSV, XLS, XLSX

### Step 2: Review Profile (1 minute)
- System automatically analyzes your data
- See row count, columns, data types
- Check for missing values

### Step 3: Clean Data (1 minute)
- Check the cleaning options you want:
  - ☐ Remove Missing Values
  - ☐ Remove Duplicates  
  - ☐ Standardize Formats
- Click "Apply Cleaning Operations"
- See how many rows were removed

### Step 4: Analyze (1 minute)
- Click "Generate Insights"
- Review statistics and patterns
- See most frequent values, distributions

### Step 5: Visualize (1 minute)
- Select a chart type (Bar, Line, Pie)
- Choose X and Y columns
- Click "Generate Chart"
- Interactive chart appears instantly!

## 📁 File Types

| Format | Extension | Status |
|--------|-----------|--------|
| CSV | .csv | ✓ Supported |
| Excel 97-2003 | .xls | ✓ Supported |
| Excel 2007+ | .xlsx | ✓ Supported |

## 🧪 Test With Sample Data

A sample CSV file is included:
```
Sample: sample_data.csv
```

**Contains:**
- 30 product records
- 7 columns (ID, Name, Category, Price, Stock, Sales, Rating)
- Some missing values (perfect for testing cleaning!)
- Mix of text and numeric data

**To Test:**
1. Go to upload section
2. Select `sample_data.csv` from Dataforge folder
3. Follow the workflow
4. See cleaning in action!

## 💡 Common Tasks

### Remove All Missing Data
1. Check "Remove Missing Values"
2. Click "Apply Cleaning Operations"
3. See rows with blanks removed

### Find Most Frequent Items
1. After cleaning, click "Generate Insights"
2. Look for "Most Frequent Values"
3. See top values in each column

### Compare Original vs Cleaned
1. Click "Comparison" tab
2. Side-by-side view of changes
3. See exactly what was modified

### Create a Bar Chart
1. Go to Visualization section
2. Select "Bar Chart"
3. Choose X-axis (e.g., Category)
4. Choose Y-axis (e.g., Sales)
5. Click "Generate Chart"

### Create a Pie Chart
1. Select "Pie Chart"
2. Choose column (e.g., Category)
3. Y-column auto-fills
4. See distribution instantly

## ⚙️ Configuration

If MySQL credentials differ:
```
Edit: config/database.php
```

```php
define('DB_HOST', 'localhost');   // Change if needed
define('DB_USER', 'root');        // Your username
define('DB_PASS', '');            // Your password
define('DB_NAME', 'dataforge_db'); // Database name
```

## 🚀 Getting Help

**For Setup Issues:**
- See INSTALLATION.md

**For Features:**
- See README.md

**For Developers:**
- See DEVELOPER.md

**Common Errors:**

| Error | Solution |
|-------|----------|
| Database connection failed | Start MySQL in XAMPP |
| File upload fails | Check uploads/ permissions |
| Chart not showing | Select valid columns |
| Data not appearing | Refresh page, check console (F12) |

## 📊 Data Limits

| Item | Limit | Note |
|------|-------|------|
| File Size | 50 MB | Configurable in php.ini |
| Rows | 1,000,000 | Limited by RAM |
| Columns | 1,000 | Practical limit |
| Chart Rows | 50,000 | For performance |

## ✨ Tips & Tricks

### Tip 1: Start with Sample Data
Use sample_data.csv to learn all features before uploading your data

### Tip 2: Clean First
Always remove missing and duplicate values before analysis

### Tip 3: Review Insights
Read the insights generated - they show important patterns

### Tip 4: Export Data
Use comparison view to verify cleaning operations worked

### Tip 5: Keep Backups
Database stores everything - backups are in MySQL

## 🔄 Workflow Best Practices

```
1. Upload ──┐
            ├─→ Profile
            ├─→ Review
            ├─→ Clean
            ├─→ Analyze
            ├─→ Visualize
            └─→ Export/Use
```

## 📱 Browser Compatibility

| Browser | Version | Support |
|---------|---------|---------|
| Chrome | 90+ | ✓ Full |
| Firefox | 88+ | ✓ Full |
| Safari | 14+ | ✓ Full |
| Edge | 90+ | ✓ Full |

## 🎯 Next Steps

After your first dataset:

1. **Customize Settings**
   - Edit config for your environment
   - Adjust upload limits if needed

2. **Add Your Data**
   - Start with smaller datasets
   - Gradually increase size

3. **Learn Advanced Features**
   - Read DEVELOPER.md for custom operations
   - Explore the code

4. **Extend Functionality**
   - Add more chart types
   - Create custom cleaning rules
   - Integrate with other systems

## 📞 Support

- **Documentation**: README.md
- **Installation Help**: INSTALLATION.md
- **Development**: DEVELOPER.md
- **Database**: config/database.sql

---

## 🎉 You're Ready!

Start exploring Dataforge now:
```
http://localhost/Dataforge/
```

**Happy data cleaning! 📊✨**
