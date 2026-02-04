# PHP Interview Code Examples

## 1. Preventing SQL Injection

### ❌ VULNERABLE CODE (Never do this!)
```php
$email = $_POST['email'];
$query = "SELECT * FROM users WHERE email = '$email'";
$result = mysqli_query($conn, $query);
// Attacker can inject: ' OR '1'='1
```

### ✅ SECURE CODE (Use prepared statements)
```php
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
$stmt->execute(['email' => $email]);
$user = $stmt->fetch();
```

## 2. Preventing XSS

### ❌ VULNERABLE CODE
```php
echo "Welcome, " . $_GET['name'];
// Attacker can inject: <script>alert('XSS')</script>
```

### ✅ SECURE CODE
```php
echo "Welcome, " . htmlspecialchars($_GET['name'], ENT_QUOTES, 'UTF-8');
```

## 3. Password Hashing

### ❌ INSECURE (md5, sha1)
```php
$hash = md5($password); // Easily cracked!
```

### ✅ SECURE (bcrypt)
```php
// Hashing
$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

// Verifying
if (password_verify($inputPassword, $storedHash)) {
    // Password correct
}
```

## 4. CSRF Protection

```php
// Generate token
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

// In form
<input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

// Validate
if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    die('CSRF validation failed');
}
```

## 5. Singleton Pattern

```php
class Database {
    private static $instance = null;
    private $connection;
    
    private function __construct() {
        $this->connection = new PDO(...);
    }
    
    private function __clone() {}
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->connection;
    }
}

// Usage
$db = Database::getInstance();
```

## 6. Repository Pattern

```php
interface UserRepositoryInterface {
    public function find(int $id): ?User;
    public function save(User $user): bool;
}

class UserRepository implements UserRepositoryInterface {
    private PDO $db;
    
    public function __construct(PDO $db) {
        $this->db = $db;
    }
    
    public function find(int $id): ?User {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch();
        return $data ? new User($data) : null;
    }
    
    public function save(User $user): bool {
        // Implementation
    }
}
```

## 7. Dependency Injection

```php
// ❌ TIGHT COUPLING
class UserController {
    private $db;
    
    public function __construct() {
        $this->db = new Database(); // Hard to test!
    }
}

// ✅ LOOSE COUPLING (Dependency Injection)
class UserController {
    private $repository;
    
    public function __construct(UserRepositoryInterface $repository) {
        $this->repository = $repository; // Easy to test!
    }
}

// Usage
$repository = new UserRepository($pdo);
$controller = new UserController($repository);
```

## 8. Magic Methods

```php
class User {
    private array $data = [];
    
    // __get: $user->name
    public function __get($name) {
        return $this->data[$name] ?? null;
    }
    
    // __set: $user->name = 'John'
    public function __set($name, $value) {
        $this->data[$name] = $value;
    }
    
    // __isset: isset($user->name)
    public function __isset($name) {
        return isset($this->data[$name]);
    }
    
    // __toString: echo $user
    public function __toString() {
        return json_encode($this->data);
    }
    
    // __call: $user->unknownMethod()
    public function __call($method, $args) {
        throw new BadMethodCallException("Method $method not found");
    }
}
```

## 9. Abstract Class vs Interface

```php
// Abstract Class (can have implementation)
abstract class Animal {
    protected string $name;
    
    abstract public function makeSound(): string;
    
    public function getName(): string {
        return $this->name;
    }
}

// Interface (only method signatures)
interface Flyable {
    public function fly(): void;
}

// Usage
class Bird extends Animal implements Flyable {
    public function makeSound(): string {
        return "Chirp";
    }
    
    public function fly(): void {
        echo "Flying...";
    }
}
```

## 10. Traits (Code Reuse)

```php
trait Timestampable {
    private $created_at;
    private $updated_at;
    
    public function setTimestamps() {
        $this->updated_at = date('Y-m-d H:i:s');
        if (!$this->created_at) {
            $this->created_at = $this->updated_at;
        }
    }
}

trait SoftDelete {
    private $deleted_at = null;
    
    public function delete() {
        $this->deleted_at = date('Y-m-d H:i:s');
    }
    
    public function isDeleted(): bool {
        return $this->deleted_at !== null;
    }
}

class User {
    use Timestampable, SoftDelete;
}
```

## 11. Exception Handling

```php
class ValidationException extends Exception {}

class UserService {
    public function createUser(array $data) {
        try {
            // Validate
            if (empty($data['email'])) {
                throw new ValidationException("Email is required");
            }
            
            // Save user
            $this->repository->save($data);
            
            return true;
        } catch (ValidationException $e) {
            // Handle validation errors
            return ['error' => $e->getMessage()];
        } catch (PDOException $e) {
            // Handle database errors
            error_log($e->getMessage());
            return ['error' => 'Database error occurred'];
        } catch (Exception $e) {
            // Handle other errors
            error_log($e->getMessage());
            return ['error' => 'An error occurred'];
        } finally {
            // Always executed
            $this->cleanup();
        }
    }
}
```

## 12. Transactions

```php
$db->beginTransaction();

try {
    // Transfer money
    $stmt1 = $db->prepare("UPDATE accounts SET balance = balance - ? WHERE id = ?");
    $stmt1->execute([100, $fromAccount]);
    
    $stmt2 = $db->prepare("UPDATE accounts SET balance = balance + ? WHERE id = ?");
    $stmt2->execute([100, $toAccount]);
    
    // Record transaction
    $stmt3 = $db->prepare("INSERT INTO transactions (from_id, to_id, amount) VALUES (?, ?, ?)");
    $stmt3->execute([$fromAccount, $toAccount, 100]);
    
    $db->commit();
} catch (Exception $e) {
    $db->rollBack();
    throw $e;
}
```

## 13. Closures and Callbacks

```php
// Simple closure
$greeting = function($name) {
    return "Hello, $name!";
};
echo $greeting("John");

// Closure with use
$tax = 0.1;
$calculateTotal = function($price) use ($tax) {
    return $price * (1 + $tax);
};

// Arrow function (PHP 7.4+)
$double = fn($n) => $n * 2;

// Callback in array functions
$numbers = [1, 2, 3, 4, 5];
$squared = array_map(fn($n) => $n ** 2, $numbers);
$evens = array_filter($numbers, fn($n) => $n % 2 === 0);
```

## 14. Generators

```php
// Memory efficient (doesn't load all at once)
function getRecords() {
    $db = Database::getInstance();
    $stmt = $db->prepare("SELECT * FROM large_table");
    $stmt->execute();
    
    while ($row = $stmt->fetch()) {
        yield $row; // Returns one at a time
    }
}

// Usage
foreach (getRecords() as $record) {
    process($record);
}
```

## 15. Type Declarations

```php
// Scalar type hints (PHP 7.0+)
function add(int $a, int $b): int {
    return $a + $b;
}

// Nullable types (PHP 7.1+)
function findUser(?int $id): ?User {
    return $id ? $this->repository->find($id) : null;
}

// Union types (PHP 8.0+)
function process(int|float $number): string {
    return "Processing: $number";
}

// Mixed type (PHP 8.0+)
function handle(mixed $data): void {
    // Can accept any type
}
```

These examples demonstrate production-ready code patterns commonly asked about in mid-level PHP interviews!
