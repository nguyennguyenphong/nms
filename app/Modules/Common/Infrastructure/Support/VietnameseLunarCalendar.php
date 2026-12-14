<?php

namespace App\Modules\Common\Infrastructure\Support;

use DateTime;
use DateTimeZone;
use Overtrue\ChineseCalendar\Calendar;

class VietnameseLunarCalendar extends Calendar
{
    protected function makeDate($string = 'now', $timezone = 'Asia/Ho_Chi_Minh')
    {
        return new DateTime($string, new DateTimeZone($timezone));
    }
}
