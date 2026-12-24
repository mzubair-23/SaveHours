<?php

namespace App\Support;

use Illuminate\Support\Carbon;

class CallTimes
{
    /**
     * Start times (UK) for the free 30-minute call. Calls run between 9 AM and 6 PM.
     *
     * @return list<string>
     */
    public static function all(): array
    {
        $times = [];

        for ($minutes = 9 * 60; $minutes + 30 <= 18 * 60; $minutes += 30) {
            $times[] = Carbon::createFromTime(intdiv($minutes, 60), $minutes % 60)->format('g:i A');
        }

        return $times;
    }
}
