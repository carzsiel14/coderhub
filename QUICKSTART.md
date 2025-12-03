# CoderHub Quick Start

Get up and running in 5 minutes!

## Quick Setup (5 minutes)

### 1. Start Services
```bash
# Start XAMPP
# Apache: Running on port 80
# MySQL: Running on port 3306
```

### 2. Import Database
```bash
# Open phpMyAdmin: http://localhost/phpmyadmin/
# Create database: coderhub
# Import: database.sql
```

### 3. Install Dependencies
```bash
cd C:\xampp\htdocs\coderhub
composer install
```

### 4. Configure
```bash
# Copy .env.example to .env
copy .env.example .env

# Update with your settings:
# - DB credentials
# - Email credentials
# - Admin email
```

### 5. Access
```
Frontend: http://localhost/coderhub/
Admin: http://localhost/coderhub/login.php
Username: admin
Password: password123
```

## What's Inside?

### Frontend Features
✨ Beautiful golden yellow design
📱 Fully responsive
🎯 Smooth animations
📧 Contact forms
💼 Portfolio showcase
⚡ Fast and modern

### Admin Features
📊 Dashboard with statistics
💼 Manage job experiences
🖼️ Portfolio management
👥 Client database
📧 Message inbox
🎁 Commission requests
🔐 Secure login

## Key Files

| File | Purpose |
|------|---------|
| `config/config.php` | Main configuration |
| `index.php` | Frontend portfolio |
| `admin.php` | Admin dashboard |
| `login.php` | Admin login |
| `api.php` | REST API |
| `css/style.css` | Golden yellow theme |
| `database.sql` | DB schema |

## Common Tasks

### Change Admin Password
1. Login to admin panel
2. Go to admin settings
3. Create new password
4. Or edit `data/password.txt` with hash

### Add Portfolio Project
1. Login to admin
2. Go to Portfolio section
3. Click "Add New"
4. Upload image and details
5. Save

### Send Email Notifications
1. Configure email in `.env`
2. Use admin to reply to messages
3. Emails sent automatically

### Customize Colors
1. Edit `css/style.css`
2. Change `--primary-color` variable
3. Save and refresh

## Branding Colors

The entire site uses these colors:
```css
--primary-color: #FFD700;    /* Golden Yellow */
--primary-hover: #e6c300;    /* Dark Gold */
--light-bg: #f8f9fa;         /* Light Gray */
--text-color: #212529;       /* Dark Text */
--element-bg: #ffffff;       /* White */
```

## File Upload Limits

- Max file size: 5MB
- Allowed formats: JPEG, PNG, GIF, WebP
- Upload directory: `/uploads/`

## Database Tables

1. **users** - Admin accounts
2. **job_experiences** - Work history
3. **portfolio** - Projects
4. **clients** - Client contacts
5. **messages** - Contact form messages
6. **commissions** - Project requests

## Troubleshooting Quick Fixes

### Database Error?
```
1. Check MySQL is running
2. Verify database created
3. Check credentials in .env
```

### Email Not Working?
```
1. Check SMTP settings
2. Verify email password
3. Test with simple message first
```

### Page Shows Error?
```
1. Check PHP version (7.4+)
2. Run composer install
3. Check error logs
```

### Admin Can't Login?
```
1. Use password123
2. Check cookies cleared
3. Verify data/password.txt exists
```

## Deploy to Production

1. **Update configuration**
   ```
   APP_ENV=production
   DEBUG_MODE=false
   Use HTTPS URLs
   ```

2. **Secure files**
   ```
   Restrict access to config
   Set proper permissions
   Use strong passwords
   ```

3. **Database**
   ```
   Backup before deploying
   Use strong DB password
   Regular backups
   ```

4. **Email**
   ```
   Use production email
   Configure SPF/DKIM
   Test thoroughly
   ```

## Need Help?

📖 See `README.md` for full documentation
🔧 See `SETUP.md` for detailed setup
📧 Contact: jcrlelis@gmail.com

---

**CoderHub v2.0 - Modern, Elegant, Golden**

Enjoy your new portfolio!
