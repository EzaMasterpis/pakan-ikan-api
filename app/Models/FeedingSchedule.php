<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeedingSchedule extends Model
{
    protected $fillable = ['device_id', 'feeding_time', 'days_of_week', 'portion', 'is_active', 'last_run_at'];
    protected $casts = ['is_active' => 'boolean', 'last_run_at' => 'datetime'];
}
