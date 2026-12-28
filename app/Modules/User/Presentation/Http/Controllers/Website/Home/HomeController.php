<?php

namespace App\Modules\User\Presentation\Http\Controllers\Website\Home;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('user/home/index');
    }
}
