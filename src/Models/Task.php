<?php
namespace App\Models;

/**
 * Task Model
 */
class Task extends BaseModel
{
    protected array $fillable = [
        'user_id', 'title', 'description',
        'priority', 'status', 'due_date'
    ];
    
    protected string $table = 'tm_tasks';
    
    public function isOverdue(): bool
    {
        if (!$this->due_date) {
            return false;
        }
        return strtotime($this->due_date) < time();
    }
}
