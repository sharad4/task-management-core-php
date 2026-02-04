<?php
// PHP script to generate all project files with proper content

$files = [
    // Continue from where we left off - create all remaining files
    'src/Models/User.php' => '<?php
namespace App\Models;

class User extends BaseModel {
    protected array $fillable = ["username", "email", "password", "first_name", "last_name"];
    protected array $hidden = ["password"];
    protected string $table = "tm_users";
}',
    
    'src/Models/Task.php' => '<?php
namespace App\Models;

class Task extends BaseModel {
    protected array $fillable = ["user_id", "title", "description", "priority", "status", "due_date"];
    protected string $table = "tm_tasks";
}',
    
    'src/Helpers/ResponseHelper.php' => '<?php
namespace App\Helpers;

class ResponseHelper {
    public static function json(array $data, int $status = 200): void {
        http_response_code($status);
        header("Content-Type: application/json");
        echo json_encode($data);
        exit;
    }
}',

    'public/.htaccess' => 'RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php [QSA,L]',

    '.gitignore' => '/logs/*.log
/public/uploads/*
!/public/uploads/.gitkeep
/vendor/
.env
.DS_Store',
];

foreach ($files as $path => $content) {
    $fullPath = __DIR__ . '/' . $path;
    $dir = dirname($fullPath);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    file_put_contents($fullPath, $content);
    echo "Created: $path\n";
}

echo "\nFiles generated successfully!\n";
