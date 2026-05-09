# Installation Guide - Dataforge

## Quick Start

### Option 1: Automatic Setup (Recommended)
1. Open your browser to: `http://localhost/Dataforge/setup.php`
2. The setup wizard will create the database and tables
3. Once complete, go to: `http://localhost/Dataforge/`

### Option 2: Manual Setup

#### Step 1: Prerequisites
- XAMPP installed and running
- MySQL database server accessible
- PHP 7.4+ enabled

#### Step 2: Create Database
```sql
CREATE DATABASE IF NOT EXISTS dataforge_db;
USE dataforge_db;
```

#### Step 3: Import Schema
Copy all SQL from `config/database.sql` and execute in phpMyAdmin or MySQL CLI:

```bash
mysql -u root -p dataforge_db < config/database.sql
```

#### Step 4: Configure Connection
Edit `config/database.php`:
```php
define('DB_HOST', 'localhost');   // Your MySQL host
define('DB_USER', 'root');        // MySQL username
define('DB_PASS', '');            // MySQL password
define('DB_NAME', 'dataforge_db'); // Database name
```

#### Step 5: Set Permissions
Ensure uploads directory is writable:
```bash
chmod 755 uploads/
chmod 755 config/
```

#### Step 6: Access Application
Visit: `http://localhost/Dataforge/`

## Troubleshooting Installation

### "Cannot connect to database"
- Check MySQL is running (XAMPP Control Panel)
- Verify credentials in `config/database.php`
- Ensure database `dataforge_db` exists
- Check `config/database.sql` was executed

### "uploads folder not writable"
```bash
# Linux/Mac
chmod 755 uploads/
chmod 755 assets/

# Windows - Right-click folder > Properties > Security > Edit > Full Control
```

### "Setup page shows connection error"
- MySQL might not be running
- Wrong credentials in database.php
- Port might be different (edit database.php)

### "Chart.js not loading"
- Check internet connection (CDN loaded from cdn.jsdelivr.net)
- If offline, download Chart.js manually to `assets/lib/`

### "File upload fails"
- Check uploads/ folder permissions
- Verify file is CSV or Excel format
- Check XAMPP's PHP upload_max_filesize setting

### "Data not appearing in tables"
- Verify data was loaded into database
- Check for JavaScript errors (F12 > Console)
- Ensure API files are accessible

## Testing the Installation

### Test 1: Database Connection
1. Open setup.php again
2. Should show "System already configured"

### Test 2: Upload Feature
1. Click upload area
2. Select `sample_data.csv`
3. Should show "File uploaded successfully"

### Test 3: Data Profiling
1. After upload, should see profile data
2. Check row/column counts display
3. Verify quality score

### Test 4: Data Cleaning
1. Check cleaning options
2. Click "Apply Cleaning Operations"
3. Should remove rows with missing values

### Test 5: Visualization
1. Select chart type (Bar/Line/Pie)
2. Choose columns
3. Should display chart

## System Requirements

| Component | Requirement |
|-----------|-------------|
| PHP | 7.4 or higher |
| MySQL | 5.7 or higher |
| RAM | 256 MB minimum |
| Disk Space | 100 MB minimum |
| Browser | Chrome, Firefox, Safari, Edge |
| Apache | With mod_rewrite |

## Recommended Upgrades

For production use, consider:
- PHP 8.1+
- MySQL 8.0+
- 1GB+ RAM
- 1GB+ Disk Space
- SSL/HTTPS enabled

## Performance Tuning

### MySQL Optimization
```sql
-- Add indexes for faster queries
CREATE INDEX idx_file_id ON raw_data(file_id);
CREATE INDEX idx_file_upload ON uploaded_files(upload_date);
```

### PHP Configuration
Edit `php.ini`:
```ini
upload_max_filesize = 50M
post_max_size = 50M
max_execution_time = 300
memory_limit = 512M
```

### Apache Configuration
Enable mod_rewrite for cleaner URLs:
```bash
a2enmod rewrite
systemctl restart apache2
```

## Security Recommendations

1. **Change Default Credentials**
   - Change MySQL password
   - Create separate database user for app

2. **Firewall Rules**
   - Only allow local access initially
   - Restrict API endpoints if going public

3. **Database Backups**
   ```bash
   mysqldump -u root -p dataforge_db > backup.sql
   ```

4. **File Permissions**
   - Set strict permissions on config files
   - Remove setup.php in production

5. **HTTPS**
   - Enable SSL for production
   - Update database.php to use https URLs

## Deployment Checklist

- [ ] Database created and configured
- [ ] File permissions set correctly
- [ ] Config file updated with credentials
- [ ] Sample data tested successfully
- [ ] All workflows tested (upload, clean, analyze, visualize)
- [ ] Backup strategy in place
- [ ] Security hardening completed
- [ ] Performance optimized
- [ ] Documentation reviewed

## Support & Issues

### Check These First:
1. XAMPP is running (Apache + MySQL green)
2. Database exists and tables are created
3. Browser console has no errors (F12)
4. File permissions are correct (755)
5. Config credentials are correct

### Contact Support:
- Review README.md for detailed docs
- Check browser console for JavaScript errors
- Check Apache error logs in XAMPP folder
- Check MySQL error logs

## Next Steps

After successful installation:

1. **Learn the Workflow**
   - Read the User Guide
   - Test with sample_data.csv

2. **Customize System**
   - Update styling in `assets/css/style.css`
   - Modify cleaning rules in `includes/DataCleaner.php`

3. **Add Data Sources**
   - Connect your own datasets
   - Implement import/export features

4. **Extend Functionality**
   - Add more chart types
   - Implement machine learning predictions
   - Add user authentication

---

**Installation Completed!** 🎉

You're ready to start cleaning and analyzing data with Dataforge.

Need help? Check README.md or the API documentation.
