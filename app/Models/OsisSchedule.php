<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OsisSchedule extends Model
{
    protected $fillable = [
        'member_name',
        'task_name',
        'day',
        'start_time',
        'end_time',
        'location',
        'notes',
    ];
}
