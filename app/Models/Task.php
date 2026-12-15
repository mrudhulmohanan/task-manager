<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'description',
        'due_date',
        'status',
        'priority',
        'project_id',
        'assigned_to_id'
    ];

    protected $casts = [
        'due_date' => 'date'
    ];

    public function project(){
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function assignedTo(){
        return $this->belongsTo(User::class, 'assigned_to_id');
    }

    public function tags(){
        return $this->belongsToMany(Tag::class);
    }
}
