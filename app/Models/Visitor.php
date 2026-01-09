<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    protected $fillable = [
        'fingerprint',
        'ip_address',
        'user_agent',
        'page',
        'referrer',
        'time_on_page',
        'screen_size',
        'language',
        'is_bot',
        'first_visit_at',
        'last_visit_at',
    ];

    protected $casts = [
        'is_bot' => 'boolean',
        'first_visit_at' => 'datetime',
        'last_visit_at' => 'datetime',
    ];

    /**
     * Get total unique visitors (excluding bots)
     */
    public static function getTotalUniqueVisitors(): int
    {
        return static::where('is_bot', false)->count();
    }

    /**
     * Get visitors today (excluding bots)
     */
    public static function getVisitorsToday(): int
    {
        return static::where('is_bot', false)
            ->whereDate('first_visit_at', today())
            ->count();
    }

    /**
     * Get visitors this month (excluding bots)
     */
    public static function getVisitorsThisMonth(): int
    {
        return static::where('is_bot', false)
            ->whereDate('first_visit_at', '>=', now()->startOfMonth())
            ->count();
    }
}
