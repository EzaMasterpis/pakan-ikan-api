<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    protected $fillable = ['device_name', 'device_code', 'connection_status', 'last_seen'];
    protected $casts = ['last_seen' => 'datetime'];

    /** Online jika ESP32 menghubungi server dalam 30 detik terakhir. */
    public function isOnline(): bool
    {
        return $this->last_seen && $this->last_seen->gt(now()->subSeconds(30));
    }
}
