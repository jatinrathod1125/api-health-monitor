<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Monitor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'url',
        'method',
        'expected_status',
        'interval_minutes',
        'is_active',
        'current_status',   // up / down / unknown
        'last_checked_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_checked_at' => 'datetime',
    ];

    public function checks()
    {
        return $this->hasMany(Check::class)->latest();
    }

    public function incidents()
    {
        return $this->hasMany(Incident::class)->latest();
    }

    public function latestCheck()
    {
        return $this->hasOne(Check::class)->latestOfMany();
    }

    // uptime % for last given hours, eg. uptime(24) or uptime(24 * 7)
    public function uptime(int $hours = 24): ?float
    {
        $total = $this->checks()
            ->where('checked_at', '>=', now()->subHours($hours))
            ->count();

        if ($total === 0) {
            return null; // no data yet
        }

        $up = $this->checks()
            ->where('checked_at', '>=', now()->subHours($hours))
            ->where('is_up', true)
            ->count();

        return round(($up / $total) * 100, 2);
    }

    public function avgResponseTime(int $hours = 24): ?int
    {
        $avg = $this->checks()
            ->where('checked_at', '>=', now()->subHours($hours))
            ->whereNotNull('response_time_ms')
            ->avg('response_time_ms');

        return $avg ? (int) round($avg) : null;
    }

    public function scopeSearch($query, ?string $search)
    {
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('url', 'like', "%{$search}%");
            });
        }

        return $query;
    }
}
