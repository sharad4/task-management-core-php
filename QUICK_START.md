# Quick Start - Run in 3 Minutes!

## Option 1: PHP Built-in Server (Easiest)

```bash
# 1. Extract the zip
unzip php-interview-project.zip
cd php-interview-project

# 2. Import database
mysql -u root -p < database/schema.sql
# Or use phpMyAdmin to import schema.sql

# 3. Start server
cd public
php -S localhost:8000

# 4. Open browser
http://localhost:8000
```

## Option 2: XAMPP/WAMP

```bash
# 1. Extract to htdocs folder
C:\xampp\htdocs\php-interview-project

# 2. Import database using phpMyAdmin
# Open: http://localhost/phpmyadmin
# Import: database/schema.sql

# 3. Open in browser
http://localhost/php-interview-project/public/
```

## Default Login Credentials

**Admin Account:**
- Email: admin@example.com
- Password: Admin123!

**User Account:**
- Email: user@example.com
- Password: User123!

## File Structure Overview

```
php-interview-project/
├── README.md               ← Start here!
├── INTERVIEW_GUIDE.md      ← Interview concepts explained
├── CODE_EXAMPLES.md        ← Copy-paste code examples
├── config/                 ← Configuration files
│   ├── config.php         ← App settings
│   ├── database.php       ← DB settings (EDIT THIS!)
│   └── autoload.php       ← PSR-4 autoloader
├── src/                    ← Source code
│   ├── Models/            ← Data models
│   ├── Database/          ← Database connection
│   ├── Security/          ← Security components
│   └── Helpers/           ← Helper functions
├── public/                 ← Web root
│   ├── index.php          ← Front controller
│   ├── login.php          ← Login page
│   └── dashboard.php      ← Dashboard
└── database/
    └── schema.sql         ← Database structure
```

## Key Files to Study

1. **OOP Concepts**
   - `src/Models/BaseModel.php` - Magic methods, inheritance
   - `src/Models/User.php` - Model implementation
   
2. **Design Patterns**
   - `src/Database/Connection.php` - Singleton pattern
   - `src/Repositories/` - Repository pattern
   
3. **Security**
   - `src/Security/Validator.php` - Input validation
   - `config/database.php` - Prepared statements
   
4. **Configuration**
   - `config/config.php` - Application config
   - `config/autoload.php` - PSR-4 autoloading

## Common Issues & Solutions

### "Cannot connect to database"
Edit `config/database.php`:
```php
define('DB_USER', 'root');      // Your MySQL username
define('DB_PASS', 'your_password');  // Your MySQL password
```

### "Permission denied" for logs/
```bash
chmod 777 logs/
chmod 777 public/uploads/
```

### ".htaccess not working"
Enable mod_rewrite:
```bash
sudo a2enmod rewrite
sudo service apache2 restart
```

## What Makes This Project Special?

✅ **Production-Ready Code** - Not a toy project
✅ **Extensive Comments** - Every file explained
✅ **Interview Focused** - Covers 100+ concepts
✅ **Security First** - Multiple protection layers
✅ **SOLID Principles** - Proper architecture
✅ **Design Patterns** - Real implementations
✅ **Best Practices** - PSR standards

## Learning Path

1. **Day 1:** Read README.md + INTERVIEW_GUIDE.md
2. **Day 2:** Study src/Models/ and src/Database/
3. **Day 3:** Review src/Security/ components
4. **Day 4:** Examine CODE_EXAMPLES.md
5. **Day 5:** Practice explaining concepts

## Interview Preparation Checklist

- [ ] Can explain Singleton pattern with pros/cons
- [ ] Know how to prevent SQL injection
- [ ] Understand SOLID principles
- [ ] Can discuss XSS and CSRF protection
- [ ] Know magic methods and their uses
- [ ] Understand PSR-4 autoloading
- [ ] Can explain abstract class vs interface
- [ ] Know password hashing best practices
- [ ] Understand sessions vs cookies
- [ ] Can discuss design patterns

## Need Help?

Every file has detailed comments explaining:
- **WHY** - The reasoning behind decisions
- **WHEN** - When to use each pattern
- **HOW** - Implementation details
- **Interview Tips** - What employers look for

**Pro Tip:** Don't just read the code - try to explain it out loud as if you're in an interview!

Good luck! 🚀
