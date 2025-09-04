<?php

namespace App\Services;

use Carbon\Carbon;

class TimezoneService
{
    /**
     * Convert a datetime from one timezone to another.
     */
    public static function convertTimezone($datetime, $fromTimezone, $toTimezone): Carbon
    {
        return Carbon::parse($datetime, $fromTimezone)->setTimezone($toTimezone);
    }

    /**
     * Convert datetime from IST to any timezone.
     */
    public static function convertFromIST($datetime, $toTimezone = 'UTC'): Carbon
    {
        return self::convertTimezone($datetime, 'Asia/Kolkata', $toTimezone);
    }

    /**
     * Convert datetime to IST from any timezone.
     */
    public static function convertToIST($datetime, $fromTimezone = 'UTC'): Carbon
    {
        return self::convertTimezone($datetime, $fromTimezone, 'Asia/Kolkata');
    }

    /**
     * Get all available timezones.
     */
    public static function getAvailableTimezones(): array
    {
        return [
            'UTC' => 'UTC',
            'Asia/Kolkata' => 'Indian Standard Time (IST)',
            'America/New_York' => 'Eastern Time (ET)',
            'America/Chicago' => 'Central Time (CT)',
            'America/Denver' => 'Mountain Time (MT)',
            'America/Los_Angeles' => 'Pacific Time (PT)',
            'Europe/London' => 'Greenwich Mean Time (GMT)',
            'Europe/Paris' => 'Central European Time (CET)',
            'Asia/Tokyo' => 'Japan Standard Time (JST)',
            'Australia/Sydney' => 'Australian Eastern Time (AET)',
        ];
    }

    /**
     * Format datetime for display with timezone.
     */
    public static function formatForDisplay($datetime, $timezone = 'UTC'): string
    {
        return Carbon::parse($datetime)->setTimezone($timezone)->format('Y-m-d H:i:s T');
    }

    /**
     * Get current time in specified timezone.
     */
    public static function now($timezone = 'UTC'): Carbon
    {
        return Carbon::now($timezone);
    }
}
