<?php

namespace App\Modules\User\Presentation\Http\Controllers\Website\Introduction;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class IntroductionController extends Controller
{
    // Display the main introduction page
    public function index(): Response
    {
        return Inertia::render('user/introduction/index');
    }
}
