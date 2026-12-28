<?php

namespace App\Modules\User\Presentation\Http\Controllers\Website\RitualRetreat;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class RitualRetreatController extends Controller
{
    // Display the ritual & retreat (nghi lễ & khóa tu) page
    public function index(): Response
    {
        return Inertia::render('user/ritual-retreat/index');
    }
}
