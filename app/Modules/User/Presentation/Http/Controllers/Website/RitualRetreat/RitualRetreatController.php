<?php

namespace App\Modules\User\Presentation\Http\Controllers\Website\RitualRetreat;

use App\Modules\Common\Presentation\Http\Controllers\Controller;

class RitualRetreatController extends Controller
{
    // Display the ritual & retreat (nghi lễ & khóa tu) page
    public function index()
    {
        return view('pages.buddhist.ritual-retreat.index');
    }
}
