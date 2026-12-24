<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Incident extends Model
{
    use HasFactory;

    protected $fillable = [
        'monitor_id',
        'started_at',
        'resolved_at',   // null means still down
        'reason',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    public function monitor()
    {
        return $this->belongsTo(Monitor::class);
    }

    public function isOpen(): bool
    {
        return $this->resolved_at === null;
    }

    // how long the site was down, in minutes
    public function durationInMinutes(): ?int
    {
        if (! $this->resolved_at) {
            return null;
        }

        return (int) $this->started_at->diffInMinutes($this->resolved_at);
    }
}
