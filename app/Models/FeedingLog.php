<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeedingLog extends Model
{
    protected $fillable = ['device_id', 'schedule_id', 'feeding_datetime', 'feeding_type', 'portion', 'status', 'description'];
    protected $casts = ['feeding_datetime' => 'datetime'];
}
