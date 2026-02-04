# Quick Setup Guide

## Installation Steps

### 1. Extract the ZIP file
```bash
unzip php-interview-project.zip
cd php-interview-project
```

### 2. Import Database
```bash
mysql -u root -p < database/schema.sql
```

Or use phpMyAdmin:
1. Open phpMyAdmin
2. Create database: `task_management`
3. Import `database/schema.sql`

### 3. Configure Database Connection
Edit `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'task_management');
define('DB_USER', 'root');  // Your MySQL username
define('DB_PASS', '');      // Your MySQL password
```

### 4. Set Permissions
```bash
chmod 777 logs/
chmod 777 public/uploads/
```

### 5. Start Server

**Option A: PHP Built-in Server**
```bash
cd public
php -S localhost:8000
```
Access: http://localhost:8000

**Option B: Apache/XAMPP**
1. Copy project to htdocs/
2. Access: http://localhost/php-interview-project/public/

**Option C: Docker**
```bash
docker run -d -p 8080:80 -v $(pwd):/var/www/html php:8.1-apache
```

### 6. Test the Application
- Navigate to login page
- Use default credentials:
  - Admin: admin@example.com / Admin123!
  - User: user@example.com / User123!

## Troubleshooting

### Database Connection Error
- Check MySQL is running
- Verify credentials in config/database.php
- Ensure database exists

### Permission Denied
```bash
chmod -R 755 .
chmod 777 logs/ public/uploads/
```

### .htaccess Not Working
Enable mod_rewrite in Apache:
```bash
sudo a2enmod rewrite
sudo service apache2 restart
```

## Features to Explore

1. **OOP Concepts** - Check src/Models/BaseModel.php
2. **Singleton Pattern** - See src/Database/Connection.php
3. **Security** - Review src/Security/ folder
4. **Validation** - Look at src/Validators/
5. **API** - Explore public/api/ endpoints

## Learning Path

1. Read README.md for overview
2. Study INTERVIEW_GUIDE.md for concepts
3. Examine code files with detailed comments
4. Try modifying features
5. Practice explaining concepts

## Support

All files contain extensive comments explaining:
- WHY each approach is used
- WHEN to apply patterns
- HOW things work internally
- What interviewers look for

Good luck with your interviews!
