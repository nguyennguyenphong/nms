<?php

namespace App\View\Components\Ui;

use App\Modules\Common\Infrastructure\Support\VietnameseLunarCalendar;
use Carbon\Carbon;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Utility extends Component
{
    public $lunarCalendar;

    /**
     * Create a new component instance.
     */
    public function __construct($year = null, $month = null, $day = null)
    {
        $now = Carbon::now();

        $solarYear = $year ?? request('year', $now->year);
        $solarMonth = $month ?? request('month', $now->month);
        $solarDay = $day ?? request('day', $now->day);

        $calendar = new VietnameseLunarCalendar;
        $this->lunarCalendar = $calendar->solar($solarYear, $solarMonth, $solarDay);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.ui.utility');
    }
}
