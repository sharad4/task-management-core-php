<?php
namespace App\Models;

/**
 * Base Model - Foundation for all models
 * Demonstrates: Magic Methods, Encapsulation, Abstract Classes
 */
abstract class BaseModel
{
    protected array $attributes = [];
    protected array $fillable = [];
    protected array $hidden = ['password'];
    
    public function __construct(array $attributes = [])
    {
        $this->fill($attributes);
    }
    
    // Magic method for property access
    public function __get(string $name)
    {
        return $this->attributes[$name] ?? null;
    }
    
    public function __set(string $name, $value): void
    {
        $this->attributes[$name] = $value;
    }
    
    public function __isset(string $name): bool
    {
        return isset($this->attributes[$name]);
    }
    
    public function __toString(): string
    {
        return json_encode($this->toArray());
    }
    
    public function fill(array $attributes): self
    {
        foreach ($attributes as $key => $value) {
            if (in_array($key, $this->fillable)) {
                $this->$key = $value;
            }
        }
        return $this;
    }
    
    public function toArray(): array
    {
        $array = $this->attributes;
        foreach ($this->hidden as $key) {
            unset($array[$key]);
        }
        return $array;
    }
}
