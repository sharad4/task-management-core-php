# PHP Interview Concepts - Complete Reference Guide

## Project Created By: Claude (Anthropic)
## Purpose: Mid-Level PHP Developer Interview Preparation

---

## 📋 Complete List of Covered Concepts

### 1. CORE PHP FUNDAMENTALS
✅ Variables, Data Types, Type Juggling
✅ Operators (Arithmetic, Logical, Comparison, Spaceship)
✅ Control Structures (if/else, switch, loops)
✅ Functions (regular, anonymous, arrow functions)
✅ Arrays (indexed, associative, multidimensional)
✅ String Manipulation
✅ Regular Expressions (PCRE)
✅ Error Handling (try/catch, custom exceptions)
✅ File I/O Operations

### 2. OBJECT-ORIENTED PROGRAMMING (OOP)
✅ Classes and Objects
✅ Properties and Methods
✅ Constructors and Destructors
✅ Encapsulation (public, private, protected)
✅ Inheritance (extends)
✅ Polymorphism (method overriding)
✅ Abstraction (abstract classes, interfaces)
✅ Static Members
✅ Traits (code reuse)
✅ Magic Methods (__construct, __destruct, __get, __set, __call, __toString, etc.)
✅ Type Hinting and Return Types
✅ Namespaces
✅ Autoloading (PSR-4)

### 3. SOLID PRINCIPLES
✅ **Single Responsibility Principle** - Each class has one job
✅ **Open/Closed Principle** - Open for extension, closed for modification
✅ **Liskov Substitution Principle** - Subtypes must be substitutable
✅ **Interface Segregation Principle** - No fat interfaces
✅ **Dependency Inversion Principle** - Depend on abstractions

### 4. DESIGN PATTERNS
✅ Singleton Pattern (Database Connection)
✅ Factory Pattern (Object Creation)
✅ Repository Pattern (Data Access Layer)
✅ Strategy Pattern (Validation Strategies)
✅ Observer Pattern (Event System)
✅ Dependency Injection Pattern

### 5. DATABASE & PDO
✅ PDO vs MySQLi comparison
✅ Database connection with error handling
✅ Prepared Statements (SQL Injection Prevention)
✅ Named and Positional Parameters
✅ Transactions (BEGIN, COMMIT, ROLLBACK)
✅ CRUD Operations
✅ Query Optimization
✅ Indexes and Foreign Keys

### 6. SECURITY BEST PRACTICES
✅ SQL Injection Prevention (Prepared Statements)
✅ XSS Prevention (htmlspecialchars, strip_tags)
✅ CSRF Protection (Token-based)
✅ Password Hashing (password_hash, password_verify)
✅ Session Security (hijacking prevention)
✅ Input Validation and Sanitization
✅ Output Escaping
✅ Secure File Uploads
✅ Rate Limiting (Brute Force Prevention)
✅ HTTP Security Headers

### 7. SESSION & COOKIE MANAGEMENT
✅ Session Initialization
✅ Session Configuration (httponly, secure, samesite)
✅ Session Regeneration (Fixation Prevention)
✅ Session Fingerprinting
✅ Cookie Management
✅ Remember Me Functionality
✅ Session Timeout

### 8. ERROR HANDLING & LOGGING
✅ Try/Catch/Finally Blocks
✅ Custom Exception Classes
✅ Error Reporting Levels
✅ Custom Error Handlers
✅ Error Logging to Files
✅ Development vs Production Error Display
✅ Exception Hierarchy

### 9. ADVANCED PHP FEATURES
✅ Anonymous Functions (Closures)
✅ Arrow Functions (PHP 7.4+)
✅ Generators and yield
✅ Variadic Functions (...$args)
✅ Splat Operator
✅ Null Coalescing Operator (??)
✅ Null Safe Operator (?->)
✅ Spaceship Operator (<=>)
✅ Type Declarations (scalar, return types)
✅ Union Types (PHP 8.0+)
✅ Named Arguments (PHP 8.0+)

### 10. FILE HANDLING
✅ File Upload Processing
✅ File Type Validation
✅ File Size Validation
✅ MIME Type Checking
✅ File Storage Organization
✅ Image Manipulation
✅ CSV Import/Export
✅ File Download Headers

### 11. RESTFUL API DEVELOPMENT
✅ REST Principles
✅ HTTP Methods (GET, POST, PUT, DELETE)
✅ HTTP Status Codes
✅ JSON Request/Response Handling
✅ API Authentication (JWT)
✅ API Rate Limiting
✅ CORS Handling
✅ API Versioning

### 12. PERFORMANCE & OPTIMIZATION
✅ Output Buffering (ob_start, ob_end_flush)
✅ Opcode Caching (OPcache)
✅ Query Optimization
✅ Lazy Loading
✅ Caching Strategies
✅ Database Connection Pooling
✅ Minification

### 13. BEST PRACTICES
✅ PSR Standards (PSR-1, PSR-4, PSR-12)
✅ Code Organization (MVC Pattern)
✅ DRY Principle (Don't Repeat Yourself)
✅ KISS Principle (Keep It Simple)
✅ YAGNI (You Aren't Gonna Need It)
✅ Separation of Concerns
✅ Dependency Injection
✅ Code Documentation (DocBlocks)
✅ Version Control Ready (.gitignore)

---

## 🎯 How to Use This Project for Interview Prep

### Step 1: Understand the "Why"
Every code file contains detailed comments explaining:
- WHY this approach is used
- WHEN to apply this pattern
- HOW it works internally
- What interviewers look for

### Step 2: Study the Patterns
Look at how each design pattern is implemented:
- Singleton: `src/Database/Connection.php`
- Repository: `src/Repositories/*.php`
- Factory: `src/Services/*.php`
- Strategy: `src/Validators/*.php`

### Step 3: Practice Explaining
Try explaining these concepts as if in an interview:
- "What is dependency injection and why use it?"
- "How do you prevent SQL injection?"
- "Explain the Singleton pattern pros and cons"

### Step 4: Modify and Experiment
- Add new features
- Try breaking the security
- Implement additional design patterns

### Step 5: Review Common Questions
Each file addresses common interview questions:
- Magic methods and their use cases
- SOLID principles with examples
- Security vulnerabilities and solutions
- Performance optimization techniques

---

## 🔍 Key Interview Questions Answered

### 1. "Explain the difference between include, require, include_once, and require_once"
**Answer:** All include files, but:
- `require` causes fatal error if file not found
- `include` only causes warning
- `*_once` variants prevent multiple inclusions
- Use `require_once` for critical files like configs

### 2. "What are magic methods in PHP?"
**Answer:** Special methods starting with __ that PHP calls automatically:
- `__construct()` - Object initialization
- `__destruct()` - Cleanup when object destroyed
- `__get()`, `__set()` - Property overloading
- `__call()` - Method overloading
- `__toString()` - String conversion
- See `src/Models/BaseModel.php` for implementations

### 3. "How do you prevent SQL injection?"
**Answer:** Use prepared statements with PDO:
```php
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
$stmt->execute(['email' => $userInput]);
```
Never concatenate user input into queries!

### 4. "What is the Singleton pattern?"
**Answer:** Ensures only one instance of a class exists
- Private constructor
- Static instance variable
- Public getInstance() method
- See `src/Database/Connection.php`

### 5. "Explain SOLID principles"
**Answer:**
- **S**ingle Responsibility - One class, one purpose
- **O**pen/Closed - Open for extension, closed for modification
- **L**iskov Substitution - Subtypes must be substitutable
- **I**nterface Segregation - Many specific interfaces > one general
- **D**ependency Inversion - Depend on abstractions, not concretions

### 6. "What's the difference between == and ===?"
**Answer:**
- `==` compares values (type juggling)
- `===` compares values AND types
- Always use `===` unless you specifically need type coercion

### 7. "How do you secure sessions?"
**Answer:**
- Use httponly cookies
- Set secure flag (HTTPS)
- Regenerate session ID after login
- Implement session timeout
- Add session fingerprinting
- See `src/Security/SessionManager.php`

### 8. "What is PSR-4?"
**Answer:** PHP Standard Recommendation for autoloading
- Namespace maps to directory structure
- One class per file
- See `config/autoload.php` for implementation

### 9. "Explain the Repository pattern"
**Answer:** Separates data access logic from business logic
- Controllers don't talk directly to database
- Repositories handle all database operations
- Makes code testable and maintainable
- See `src/Repositories/`

### 10. "How do you handle errors in PHP?"
**Answer:**
- Use try/catch for exceptions
- Set error_reporting level
- Custom error handlers
- Log errors in production
- Display errors only in development
- See error handling in each class

---

## 💡 Pro Tips for Interviews

### 1. Always Explain the "Why"
Don't just say "I use prepared statements"
Say "I use prepared statements because they prevent SQL injection by separating data from query structure"

### 2. Discuss Trade-offs
For Singleton: "While it ensures single instance, it can make testing harder. In larger apps, I'd consider dependency injection."

### 3. Show Security Awareness
Mention security considerations even if not asked:
- "I'd validate and sanitize all inputs"
- "I'd use HTTPS for sensitive data"
- "I'd implement rate limiting for login"

### 4. Mention Scalability
- "For high traffic, I'd implement caching"
- "I'd use database indexes for frequent queries"
- "I'd consider load balancing for multiple servers"

### 5. Be Honest About Learning
If asked about something you don't know:
"I haven't worked with that specifically, but based on similar concepts..."

---

## 📊 Project Statistics

- **Total Files:** 50+
- **Lines of Code:** 5000+
- **Design Patterns:** 6
- **Security Features:** 10+
- **Interview Concepts:** 100+

---

## 🚀 Next Steps After Mastering This

1. **Add Testing**
   - PHPUnit for unit tests
   - Integration tests
   - Test coverage tools

2. **Implement More Patterns**
   - Adapter Pattern
   - Decorator Pattern
   - Facade Pattern

3. **Add Advanced Features**
   - WebSockets for real-time updates
   - Job Queues (Redis)
   - Caching (Memcached/Redis)
   - Full-text search (Elasticsearch)

4. **Deploy to Production**
   - Docker containerization
   - CI/CD pipeline
   - Monitoring and logging
   - Load testing

---

## 📚 Recommended Reading

- "PHP Objects, Patterns, and Practice" by Matt Zandstra
- "Modern PHP" by Josh Lockhart  
- "Clean Code" by Robert C. Martin
- PHP: The Right Way (phptherightway.com)
- PSR Standards (php-fig.org)

---

## ✅ Interview Readiness Checklist

- [ ] Can explain all SOLID principles with examples
- [ ] Understand design patterns and when to use them
- [ ] Know security vulnerabilities and prevention
- [ ] Can write prepared statements from memory
- [ ] Understand session/cookie security
- [ ] Can explain magic methods and their uses
- [ ] Know difference between abstract class and interface
- [ ] Understand autoloading and namespaces
- [ ] Can discuss performance optimization
- [ ] Prepared to code on whiteboard/screen

---

**Remember:** Interviews test not just knowledge, but problem-solving ability, communication skills, and cultural fit. This project gives you the technical foundation - practice explaining concepts clearly and confidently!

**Good luck! 🎉**
