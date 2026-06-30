<?php

use Illuminate\Support\Carbon;

/*
|--------------------------------------------------------------------------
| Global helper polyfills
|--------------------------------------------------------------------------
| Lumen does not ship Laravel's Foundation helpers, so a few commonly used
| date helpers are polyfilled here and autoloaded via composer "files".
*/

if (! function_exists('now')) {
    function now($tz = null): Carbon
    {
        return Carbon::now($tz);
    }
}

if (! function_exists('today')) {
    function today($tz = null): Carbon
    {
        return Carbon::today($tz);
    }
}
