<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Check extends Model
{
    use HasFactory;

    // checks table only grows, we never update a row
    public $timestamps = false;

    protected $fillable = [
        'monitor_id',
        'status_code',      // null when request totally failed (timeout etc.)
        'response_time_ms',
        'is_up',
        'error_message',
        'checked_at',
    ];

    protected $casts = [
        'is_up' => 'boolean',
        'checked_at' => 'datetime',
    ];

    public function monitor()
    {
        return $this->belongsTo(Monitor::class);
    }
}
