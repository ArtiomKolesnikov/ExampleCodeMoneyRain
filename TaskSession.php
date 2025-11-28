<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskSession extends Model
{
    protected $fillable = [
        'user_id',
        'task_id',
        'started_at',
        'finished_at',
        'duration',
    ];

    public $timestamps = false;

    protected $casts = [
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];
}
