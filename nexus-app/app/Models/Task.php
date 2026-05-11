<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // Required for "The Vault"
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    /** @use HasFactory<\Database\Factories\TaskFactory> */
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     * These allow you to create/update tasks using Task::create([...])
     */
    protected $fillable = [
        'user_id', 
        'task_name', 
        'priority', 
        'status',    
        'is_starred', 
        'deadline'   
    ];

    /**
     * The attributes that should be cast to native types.
     * This ensures 'deadline' is a Carbon object and 'is_starred' is a true/false boolean.
     */
    protected $casts = [
        'deadline' => 'date',
        'is_starred' => 'boolean',
    ];

    /**
     * Relationship: A task belongs to a user.
     * This allows you to call $task->user to see who created it.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope: Filter tasks by their priority.
     * Example usage: Task::highPriority()->get();
     */
    public function scopeHighPriority($query)
    {
        return $query->where('priority', 'High');
    }

    /**
     * Helper: Check if the task is overdue.
     * Returns true if there is a deadline and it's in the past.
     */
    public function isOverdue(): bool
    {
        return $this->deadline && $this->deadline->isPast() && $this->status !== 'completed';
    }
}