<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'status',
        'started_at',
        'ended_at',
    ];

    protected $casts = [
        // 'started_at' => 'date',
        // 'ended_at' => 'date',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}
