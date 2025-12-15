<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'title_en', 'description', 'study_type', 'professor_id'];

    public function professor()
    {
        return $this->belongsTo(User::class, 'professor_id');
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'student_task', 'task_id', 'student_id')
                    ->withPivot(['priority', 'approved'])
                    ->withTimestamps();
    }
}
