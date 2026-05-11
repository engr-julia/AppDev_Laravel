<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    /**
     * Seeds the Nexus with default data for new users.
     */
    public function seedDefaultTasks(): void
    {
        $defaults = [
            ['task_name' => 'Logo Design 🎨', 'priority' => 'High', 'status' => 'todo', 'is_starred' => true, 'deadline' => '2026-05-12'],
            ['task_name' => 'Website Design & Development 💻', 'priority' => 'Medium', 'status' => 'in_progress', 'is_starred' => false, 'deadline' => '2026-04-01'],
            ['task_name' => 'Flutter App Development 📱', 'priority' => 'Medium', 'status' => 'todo', 'is_starred' => false, 'deadline' => '2026-03-04'],
            ['task_name' => 'UI/UX Design Review ✨', 'priority' => 'High', 'status' => 'todo', 'is_starred' => false, 'deadline' => '2026-05-07'],
            ['task_name' => 'Content Writing ✍️', 'priority' => 'Medium', 'status' => 'completed', 'is_starred' => false, 'deadline' => '2026-05-06'],
            ['task_name' => 'Mockup 🖼️', 'priority' => 'High', 'status' => 'todo', 'is_starred' => false, 'deadline' => '2026-05-07'],
            ['task_name' => 'Regarding Posts 📝', 'priority' => 'High', 'status' => 'todo', 'is_starred' => false, 'deadline' => '2026-05-05'],
            ['task_name' => 'PSD to HTML Conversion 🛠️', 'priority' => 'Medium', 'status' => 'todo', 'is_starred' => false, 'deadline' => '2026-05-12'],
            ['task_name' => 'Nexus Fully Restored 🧠', 'priority' => 'High', 'status' => 'todo', 'is_starred' => true, 'deadline' => now()->format('Y-m-d')],
        ];

        foreach ($defaults as $task) {
            $this->tasks()->create($task);
        }
    }
}