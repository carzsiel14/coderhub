# CoderHub - Creative Web Developer Portfolio

A modern, elegant web portfolio platform with golden yellow branding. Built with PHP, Bootstrap 5, and jQuery.

![Version](https://img.shields.io/badge/version-2.0.0-gold)
![PHP](https://img.shields.io/badge/php-%3E%3D7.4-777BB4)
![License](https://img.shields.io/badge/license-MIT-green)

## Features

✨ **Modern Design**
- Elegant golden yellow branding throughout
- Responsive Bootstrap 5 layout
- Smooth animations and transitions
- Mobile-first approach

🎨 **Customization**
- Easy configuration via centralized config file
- Customizable color scheme via CSS variables
- Simple admin interface

💼 **Portfolio Management**
- Display job experiences
- Showcase portfolio projects
- Manage commission requests
- Handle client inquiries

📧 **Communication**
- Email notifications via PHPMailer
- Commission request forms
- Contact message system
- Admin reply functionality

🔐 **Security**
- Password-protected admin panel
- Session-based authentication
- Prepared SQL statements for all queries
- CORS headers configured

## Project Structure

```
coderhub/
├── config/
│   └── config.php              # Centralized configuration
├── css/
│   ├── bootstrap.min.css       # Bootstrap framework
│   ├── dataTables.bootstrap5.min.css
│   └── style.css               # Custom golden theme styles
├── js/
│   ├── bootstrap.bundle.min.js
│   ├── jquery-3.7.0.js
│   ├── jquery.dataTables.min.js
│   └── dataTables.bootstrap5.min.js
├── uploads/                    # Portfolio images storage
├── vendor/                     # Composer dependencies
├── data/
│   └── password.txt            # Admin password hash
├── .env.example                # Environment template
├── api.php                     # RESTful API endpoints
├── index.php                   # Frontend portfolio
├── admin.php                   # Admin dashboard
├── login.php                   # Admin login page
├── db_connect.php              # Database connection
├── db_config.php               # Legacy config (deprecated)
├── database.sql                # Database schema
├── composer.json               # PHP dependencies
└── README.md                   # This file
```

## Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Composer
- Web server (Apache, Nginx, etc.)

### Step 1: Clone/Download Project
```bash
cd c:\xampp\htdocs
# Clone or download the coderhub project
```

### Step 2: Install Dependencies
```bash
cd coderhub
composer install
```

### Step 3: Database Setup
1. Create a new MySQL database:
```sql
CREATE DATABASE coderhub CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
```

2. Import the database schema:
```bash
mysql -u root coderhub < database.sql
```

### Step 4: Configuration
1. Copy `.env.example` to `.env`:
```bash
copy .env.example .env
```

2. Update `.env` with your settings:
```
DB_HOST=localhost
DB_NAME=coderhub
DB_USER=root
DB_PASS=your_password
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
ADMIN_EMAIL=admin@example.com
```

3. Update `config/config.php` if needed for advanced settings

### Step 5: Set Permissions
```bash
# Create uploads directory if not exists
mkdir uploads
# Set proper permissions
chmod 755 uploads
chmod 755 data
```

### Step 6: Access the Application
- Frontend: `http://localhost/coderhub/`
- Admin Panel: `http://localhost/coderhub/login.php`
- Default Credentials:
  - Username: `admin`
  - Password: `password123` (Change this immediately!)

## Configuration

### Main Configuration File (`config/config.php`)

```php
// Application
define('APP_NAME', 'CoderHub');
define('DEBUG_MODE', false);

// Branding Colors
define('PRIMARY_COLOR', '#FFD700');      // Golden Yellow
define('PRIMARY_HOVER', '#e6c300');      // Darker Gold

// Database
define('DB_HOST', 'localhost');
define('DB_NAME', 'coderhub');

// Email
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_USERNAME', 'your-email@gmail.com');
```

### Environment Variables
All sensitive information should be in `.env` file:
- Database credentials
- Email credentials
- API keys
- Admin settings

## Usage

### Frontend Features

#### Home Page (`index.php`)
- Hero section with call-to-action buttons
- About section with profile information
- Job experiences display
- Portfolio showcase
- Services highlight
- Commission request form
- Contact message form
- Responsive footer

### Admin Dashboard (`admin.php`)

#### Dashboard
View statistics and quick metrics:
- Total job experiences
- Total portfolio items
- Total clients
- Unread messages
- Unread commissions

#### Job Experiences
- Add new work experience
- Edit existing experiences
- Delete experiences
- View detailed information

#### Portfolio
- Upload project images
- Add project descriptions
- Manage project URLs
- Delete projects

#### Clients
- Maintain client database
- Store contact information
- Add notes and details

#### Messages
- View contact form messages
- Mark messages as read/unread
- Reply to messages via email
- Delete messages

#### Commissions
- Review commission requests
- Check project details and budget
- Communicate with requesters
- Manage request status

## API Endpoints

### Job Experiences
```
GET    /api.php/job_experiences       - List all
POST   /api.php/job_experiences       - Create new
PUT    /api.php/job_experiences/{id}  - Update
DELETE /api.php/job_experiences/{id}  - Delete
```

### Portfolio
```
GET    /api.php/portfolio             - List all
POST   /api.php/portfolio             - Create new (with file upload)
PUT    /api.php/portfolio/{id}        - Update
DELETE /api.php/portfolio/{id}        - Delete
```

### Messages
```
GET    /api.php/messages              - List all
POST   /api.php/messages              - Create new
PUT    /api.php/messages/{id}         - Update read status
DELETE /api.php/messages/{id}         - Delete
```

### Commissions
```
GET    /api.php/commissions           - List all
POST   /api.php/commissions           - Create new
PUT    /api.php/commissions/{id}      - Update read status
DELETE /api.php/commissions/{id}      - Delete
```

### Email Utilities
```
POST   /api.php/send_reply            - Send reply email
```

## Customization

### Color Scheme
Edit `css/style.css`:
```css
:root {
    --primary-color: #FFD700;        /* Golden Yellow */
    --primary-hover: #e6c300;        /* Darker Gold */
    --secondary-color: #f8f9fa;      /* Light Gray */
    --text-color: #212529;           /* Dark Text */
    --element-bg: #ffffff;           /* White Background */
}
```

### Typography
Edit font settings in `css/style.css`:
```css
body {
    font-family: 'Poppins', sans-serif;
    font-size: 16px;
    line-height: 1.6;
}
```

### Personal Information
Update `config/config.php`:
```php
define('DEVELOPER_NAME', 'Your Name');
define('DEVELOPER_EMAIL', 'your-email@gmail.com');
define('DEVELOPER_EDUCATION', 'Your Education');
```

## Security Best Practices

1. **Change Default Password**
   - Login and change admin password immediately
   - Use strong, complex passwords

2. **Update Configuration**
   - Set `DEBUG_MODE` to `false` in production
   - Update email credentials
   - Configure proper database user permissions

3. **HTTPS**
   - Always use HTTPS in production
   - Update API_BASE_URL to use https://

4. **File Permissions**
   - Set proper permissions on uploads directory
   - Protect configuration files
   - Restrict admin access by IP if possible

5. **Regular Backups**
   - Backup database regularly
   - Backup uploaded files
   - Version control your changes

## Troubleshooting

### Database Connection Error
- Verify database is running
- Check DB credentials in config
- Ensure database exists

### Email Not Sending
- Verify SMTP credentials
- Check Gmail allows "Less Secure App Access"
- Look at error logs for details

### Images Not Uploading
- Check uploads directory permissions
- Verify file size limits
- Ensure correct MIME types

### Admin Login Failed
- Clear browser cookies
- Check password file exists at `data/password.txt`
- Verify session configuration

## Technology Stack

- **Frontend**: HTML5, CSS3, Bootstrap 5, jQuery
- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Email**: PHPMailer
- **Build Tools**: Composer
- **Version Control**: Git

## Dependencies

### PHP (via Composer)
- `phpmailer/phpmailer`: Email sending library

### JavaScript Libraries
- Bootstrap 5
- jQuery 3.7
- DataTables

### CSS Framework
- Bootstrap 5
- Font Awesome 6.5.1
- Google Fonts (Poppins)

## License

This project is licensed under the MIT License - see LICENSE file for details.

## Support & Contact

For issues, questions, or suggestions:
- Email: jcrlelis@gmail.com
- GitHub: [Your Repository]
- Portfolio: [Your Website]

## Changelog

### Version 2.0.0 (Current)
- Complete redesign with golden yellow branding
- Centralized configuration system
- Enhanced CSS styling
- Improved responsive design
- Better admin interface
- Updated documentation

### Version 1.0.0
- Initial project setup
- Basic portfolio features
- Admin functionality
- Contact forms

## Contributing

Contributions are welcome! Please follow these steps:
1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Create a Pull Request

## Author

**John Carl Ray R. Lelis**
- Email: jcrlelis@gmail.com
- Education: BS Information Technologies, St. Mary's College of Bansalan Inc. (2024)

## Acknowledgments

- Bootstrap 5 team for the excellent framework
- Font Awesome for icons
- Google Fonts for Poppins typeface
- jQuery community
- PHPMailer developers

---

**Last Updated**: December 2025

For the latest updates and improvements, visit the repository regularly!
