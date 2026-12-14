<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeedingCommand extends Model
{
    protected $fillable = ['device_id', 'schedule_id', 'feeding_type', 'portion', 'status', 'sent_at'];
    protected $casts = ['sent_at' => 'datetime'];
}
