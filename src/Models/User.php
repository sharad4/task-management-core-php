<?php
namespace App\Models;

/**
 * User Model
 * 
 * Represents a user in the system
 */
class User extends BaseModel
{
    protected array $fillable = [
        'username', 'email', 'password', 
        'first_name', 'last_name', 'role'
    ];
    
    protected array $hidden = ['password'];
    
    protected string $table = 'tm_users';
    
    public function getFullName(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }
    
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
