<?php

namespace App\Support;

class StatusLabel
{
    public static function format(string $status): string
    {
        $status = strtolower($status);

        return match ($status) {
            'check_in', 'checked_in' => 'Check-In',
            'check_out', 'checked_out' => 'Check-Out',
            default => ucwords(str_replace('_', '-', $status), ' -'),
        };
    }
}
