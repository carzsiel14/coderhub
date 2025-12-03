# CoderHub Setup Guide

Complete step-by-step guide to get CoderHub up and running.

## Prerequisites

Before starting, ensure you have:
- XAMPP or similar (Apache, MySQL, PHP)
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Composer
- Text editor or IDE
- Browser with JavaScript enabled

## Installation Steps

### Step 1: Project Location
Ensure the project is in the correct directory:
```
C:\xampp\htdocs\coderhub\
```

### Step 2: Install Composer Dependencies
```bash
cd C:\xampp\htdocs\coderhub
composer install
```

This will install PHPMailer and other dependencies.

### Step 3: Create Database

#### Method A: Using phpMyAdmin
1. Open phpMyAdmin: http://localhost/phpmyadmin/
2. Click "New" on the left panel
3. Database name: `coderhub`
4. Collation: `utf8mb4_general_ci`
5. Click "Create"
6. Select the `coderhub` database
7. Click "Import" tab
8. Upload `database.sql` file
9. Click "Import"

#### Method B: Using Command Line
```bash
# Start MySQL
mysql -u root

# Create database
CREATE DATABASE coderhub CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE coderhub;

# Import schema
SOURCE database.sql;
```

### Step 4: Create Configuration File

1. Create `C:\xampp\htdocs\coderhub\.env` file:
```
APP_ENV=production
APP_VERSION=2.0.0

DB_HOST=localhost
DB_PORT=3306
DB_NAME=coderhub
DB_USER=root
DB_PASS=

MAIL_HOST=smtp.gmail.com
MAIL_PORT=465
MAIL_ENCRYPTION=ssl
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME=CoderHub
ADMIN_EMAIL=admin@example.com
```

### Step 5: Update Email Configuration

For Gmail SMTP:
1. Go to: https://myaccount.google.com/apppasswords
2. Generate an app password
3. Use this password in `.env` file as `MAIL_PASSWORD`

For other email providers, update these settings:
- `MAIL_HOST`: Your SMTP server
- `MAIL_PORT`: Typically 587 (TLS) or 465 (SSL)
- `MAIL_USERNAME`: Your email
- `MAIL_PASSWORD`: Your email password or app password

### Step 6: Set Directory Permissions

```bash
# Navigate to coderhub directory
cd C:\xampp\htdocs\coderhub

# Create uploads directory if it doesn't exist
mkdir uploads

# Set permissions (Windows)
# Right-click folder → Properties → Security → Edit Permissions
# Or use command:
icacls uploads /grant Everyone:F

# Set data directory permissions
icacls data /grant Everyone:F
```

### Step 7: Change Admin Password

1. Navigate to: `C:\xampp\htdocs\coderhub\data\password.txt`
2. Delete existing hash
3. Create new password hash using PHP:
   ```php
   <?php
   echo password_hash('your_new_password', PASSWORD_DEFAULT);
   ?>
   ```
4. Copy hash into `password.txt`
5. Or use login page with default credentials and change via admin panel

### Step 8: Start Services

1. Start XAMPP:
   - Click "Start" next to Apache
   - Click "Start" next to MySQL

2. Verify services:
   - Apache: http://localhost/
   - MySQL: http://localhost/phpmyadmin/

### Step 9: Access Application

#### Frontend
- URL: http://localhost/coderhub/
- No login required
- View portfolio, jobs, projects, services, etc.

#### Admin Panel
- URL: http://localhost/coderhub/login.php
- Username: `admin`
- Password: `password123` (change immediately!)

## First-Time Setup Checklist

- [ ] Database created and imported
- [ ] Composer dependencies installed
- [ ] `.env` file created with correct settings
- [ ] Email configuration verified
- [ ] Uploads directory has write permissions
- [ ] Admin password changed
- [ ] Frontend loads correctly
- [ ] Admin login works
- [ ] Test email sending (contact form)

## Configuration Files

### Main Config: `config/config.php`
Contains:
- Application settings
- Color scheme
- Database connection
- Email settings
- Security settings
- Feature flags

### Legacy Config: `db_config.php`
- Kept for backward compatibility
- Includes centralized config automatically
- Don't modify directly

### Database: `database.sql`
- Complete schema with tables
- User credentials
- Initial data

## Database Schema

### Tables Created
1. **users** - Admin accounts
2. **job_experiences** - Work history
3. **portfolio** - Project showcases
4. **clients** - Client database
5. **messages** - Contact messages
6. **commissions** - Project requests

### Default Admin User
- Username: `admin`
- Password: `password123` (CHANGE THIS!)
- Hash stored in: `data/password.txt`

## Customization

### Update Personal Information
Edit `config/config.php`:
```php
define('DEVELOPER_NAME', 'Your Name');
define('DEVELOPER_EMAIL', 'your-email@gmail.com');
define('DEVELOPER_EDUCATION', 'Your Education Details');
```

### Change Colors
Edit `css/style.css`:
```css
:root {
    --primary-color: #FFD700;        /* Golden Yellow - Change here */
    --primary-hover: #e6c300;        /* Darker variant */
}
```

### Update Social Links
In `index.php`, update social media links in footer

### Configure Services
Add/edit services in `index.php` services section

## Troubleshooting

### "Database connection error"
**Solution:**
1. Check MySQL is running
2. Verify database credentials in `.env`
3. Ensure database `coderhub` exists
4. Check database user permissions

### "Email not sending"
**Solution:**
1. Verify SMTP credentials in `.env`
2. For Gmail: Allow "Less Secure App Access"
3. Check firewall isn't blocking SMTP port
4. Verify email configuration is correct

### "Admin login not working"
**Solution:**
1. Clear browser cookies
2. Check `data/password.txt` file exists
3. Verify username is `admin`
4. Regenerate password hash

### "Uploaded images not showing"
**Solution:**
1. Check `uploads/` directory exists
2. Verify directory has write permissions
3. Check file size limits
4. Verify image format is supported (jpeg, png, gif, webp)

### "Blank pages or PHP errors"
**Solution:**
1. Enable error logging in `config/config.php`
2. Check PHP error logs
3. Verify PHP version is 7.4+
4. Check all dependencies installed via Composer

## Security Recommendations

1. **Change Default Password**
   - Change admin password immediately after login
   - Use strong, complex passwords (mix of upper, lower, numbers, symbols)

2. **Update Email Credentials**
   - Don't use personal email
   - Create dedicated email account for notifications
   - Use Gmail app passwords, not main password

3. **HTTPS Setup**
   - Use SSL certificate in production
   - Update all URLs to use https://
   - Update API_BASE_URL in config

4. **File Permissions**
   - Restrict access to sensitive files
   - Protect config files
   - Regular backups of database and uploads

5. **Regular Maintenance**
   - Update dependencies via Composer
   - Monitor error logs
   - Regular database backups
   - Clean up old uploaded files

## Performance Tips

1. **Optimize Images**
   - Compress portfolio images before uploading
   - Use appropriate image formats
   - Implement lazy loading

2. **Cache Settings**
   - Enable browser caching
   - Implement CDN for assets
   - Minimize CSS/JS files

3. **Database**
   - Index important columns
   - Regular backups
   - Monitor query performance

## Backup & Restore

### Backup Database
```bash
mysqldump -u root coderhub > backup.sql
```

### Restore Database
```bash
mysql -u root coderhub < backup.sql
```

### Backup Everything
```bash
# Zip entire project
7z a coderhub_backup.7z coderhub\
```

## Support Resources

- **Documentation**: See README.md
- **API Reference**: See api.php comments
- **Error Logs**: Check PHP error logs
- **Database**: Use phpMyAdmin for management

## Next Steps

1. Add your job experiences via admin panel
2. Upload portfolio projects
3. Add services and skills
4. Customize colors and branding
5. Test all forms and email notifications
6. Set up regular backups
7. Monitor for errors and issues

---

**Need Help?**
- Check README.md for detailed information
- Review error logs for issues
- Verify all configuration settings
- Ensure all prerequisites are met

Good luck with your CoderHub portfolio!
