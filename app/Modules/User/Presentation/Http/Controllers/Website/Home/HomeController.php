<?php

namespace App\Modules\User\Presentation\Http\Controllers\Website\Home;

use App\Modules\Common\Presentation\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function index()
    {
        return view('pages.buddhist.home.index');
    }
}
