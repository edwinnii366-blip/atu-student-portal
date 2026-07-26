# ATU Student Portal - Installation Guide

## Prerequisites

- **XAMPP 7.4+** (or similar PHP/MySQL stack)
- **PHP 7.4+** with extensions: PDO, MySQL, GD, JSON, OpenSSL
- **MySQL 5.7+**
- **Modern web browser** (Chrome, Firefox, Safari, Edge)
- **Git** (optional)

## Step-by-Step Installation

### 1. Extract Project Files

```bash
# Extract the ZIP file to XAMPP htdocs directory
# Windows: C:\xampp\htdocs
# Mac: /Applications/XAMPP/htdocs
# Linux: /opt/lampp/htdocs

cd C:\xampp\htdocs
tar -xzf atu-student-portal.tar.gz
# or unzip atu-student-portal.zip
```

### 2. Start XAMPP Services

#### Windows
1. Open XAMPP Control Panel
2. Click "Start" for Apache
3. Click "Start" for MySQL
4. Wait for both to show "Running"

#### Mac/Linux
```bash
sudo /Applications/XAMPP/xamppfiles/xampp start
# or
sudo /opt/lampp/xampp start
```

### 3. Create Database

#### Using phpMyAdmin (GUI)
1. Open browser and go to `http://localhost/phpmyadmin`
2. Click "New" in left sidebar
3. Enter database name: `atu_student_portal`
4. Click "Create"
5. Select the new database
6. Click "Import" tab
7. Choose `database/schema.sql`
8. Click "Go"
9. Repeat with `database/seeders/sample-data.sql`

#### Using Command Line
```bash
# Connect to MySQL
mysql -u root -p

# Create database
CREATE DATABASE atu_student_portal;
USE atu_student_portal;

# Import schema
SOURCE C:/xampp/htdocs/atu-student-portal/database/schema.sql;

# Import sample data
SOURCE C:/xampp/htdocs/atu-student-portal/database/seeders/sample-data.sql;

# Exit
EXIT;
```

### 4. Configure Environment

```bash
cd C:\xampp\htdocs\atu-student-portal

# Copy environment template
copy .env.example .env
# or on Mac/Linux:
cp .env.example .env
```

Edit `.env` file:
```env
DB_HOST=localhost
DB_PORT=3306
DB_NAME=atu_student_portal
DB_USER=root
DB_PASSWORD=
APP_KEY=your-secret-key-here-min-32-characters
APP_URL=http://localhost/atu-student-portal
APP_DEBUG=true
```

### 5. Set File Permissions

#### Windows (Run Command Prompt as Administrator)
```cmd
cd C:\xampp\htdocs\atu-student-portal
icacls storage /grant Everyone:(OI)(CI)F /T
icacls app /grant Everyone:(OI)(CI)R /T
```

#### Mac/Linux
```bash
cd /opt/lampp/htdocs/atu-student-portal
chmod 755 app resources
chmod 777 storage storage/logs storage/uploads storage/uploads/profiles storage/uploads/assignments
```

### 6. Access the Application

Open your web browser and navigate to:
```
http://localhost/atu-student-portal
```

### 7. Default Login Credentials

#### Admin Account
- **Email:** `admin@atu.edu.gh`
- **Password:** `Admin@123`

#### Student Account
- **Email:** `student001@atu.edu.gh`
- **Password:** `Student@123`

#### Lecturer Account
- **Email:** `lecturer001@atu.edu.gh`
- **Password:** `Lecturer@123`

## First Time Setup Wizard

On first login as admin:
1. Change default admin password
2. Configure system settings
3. Review and update department information
4. Import additional student/lecturer data if needed

## Installing as PWA

### Mobile (iOS/Android)
1. Open application in mobile browser
2. Tap share/menu button
3. Tap "Add to Home Screen" or "Install App"
4. Name the app and confirm
5. App will work offline

### Desktop (Windows/Mac)
1. Open application in Chrome/Edge
2. Click install button in address bar (or menu → Install)
3. Confirm installation
4. App will launch in window mode
5. Works offline after installation

## Importing Student Data from CSV

### CSV Format
Create a CSV file with the following columns:
```
matriculation_number,first_name,last_name,email,phone,programme_id,department_id,year_of_study,semester
```

Example:
```csv
SCIT/001/21,John,Doe,john.doe@atu.edu.gh,0123456789,1,1,1,1
SCIT/002/21,Jane,Smith,jane.smith@atu.edu.gh,0123456790,1,1,1,1
```

### Import Steps
1. Login as Admin
2. Go to Admin → Data Management → Import
3. Select CSV file
4. Review preview
5. Click "Import" to proceed

## Troubleshooting

### "Error establishing database connection"
- **Cause:** MySQL not running or wrong credentials
- **Solution:** 
  1. Start MySQL in XAMPP
  2. Check DB_USER and DB_PASSWORD in .env
  3. Verify database exists: `mysql -u root -e "SHOW DATABASES;"`

### "Class not found" errors
- **Cause:** Missing app/config/database.php
- **Solution:** Verify file exists and check include paths

### Cannot upload files
- **Cause:** Wrong folder permissions
- **Solution:** Set `storage/uploads` to 777 permissions

### Service Worker not installing
- **Cause:** HTTPS required or manifest.json missing
- **Solution:** 
  1. Use HTTPS or localhost for Service Workers
  2. Check browser console for errors
  3. Clear cache and reload

### Login fails with correct credentials
- **Cause:** Session/cookie issues or database connection
- **Solution:**
  1. Clear browser cookies
  2. Check PHP session directory is writable
  3. Verify database has user records

### Offline sync not working
- **Cause:** IndexedDB disabled or browser doesn't support
- **Solution:**
  1. Enable IndexedDB in browser settings
  2. Check browser console for errors
  3. Verify Service Worker is registered

## Performance Optimization

### Enable Caching
```php
// Add to app/config/config.php
define('CACHE_ENABLED', true);
define('CACHE_DRIVER', 'file'); // or 'database'
```

### Enable Database Query Logging
```php
// For debugging performance
define('LOG_QUERIES', true);
```

### Optimize Images
```bash
# Use ImageMagick or similar
convert profile.jpg -resize 500x500 -quality 85 profile-opt.jpg
```

## Backup & Restore

### Backup Database
```bash
mysqldump -u root -p atu_student_portal > backup_atu.sql
```

### Restore Database
```bash
mysql -u root -p atu_student_portal < backup_atu.sql
```

### Backup Application Files
```bash
# Windows
tar -czf atu-backup.tar.gz C:\xampp\htdocs\atu-student-portal

# Mac/Linux
tar -czf atu-backup.tar.gz /opt/lampp/htdocs/atu-student-portal
```

## Production Deployment

### Pre-Deployment Checklist
- [ ] Change default passwords
- [ ] Set APP_DEBUG=false
- [ ] Set APP_ENV=production
- [ ] Configure HTTPS/SSL certificate
- [ ] Set up daily database backups
- [ ] Configure error logging
- [ ] Enable MySQL password authentication
- [ ] Set proper file permissions (600 for config files)
- [ ] Disable phpMyAdmin access
- [ ] Configure firewall rules

### Production Environment
1. Use managed hosting with PHP 7.4+ and MySQL 5.7+
2. Configure HTTPS/SSL certificate (Let's Encrypt recommended)
3. Set up regular database backups
4. Configure error logging and monitoring
5. Enable rate limiting on login endpoints
6. Set up CDN for static assets
7. Configure proper CORS headers
8. Enable database query caching

## Support & Help

- Check browser console for JavaScript errors (F12)
- Review PHP error logs in `storage/logs/`
- Check MySQL error log in XAMPP
- Review application README.md

## Next Steps

1. Familiarize yourself with the [Database Schema](DATABASE.md)
2. Review [API Documentation](API.md)
3. Read security guidelines in [SECURITY.md](SECURITY.md)
4. Explore admin dashboard features
5. Import your institution's data

---

**Installation completed!** Your ATU Student Portal is ready to use.
