<?php

namespace App\Modules\User\Presentation\Http\Controllers\Website\Introduction;

use App\Modules\Common\Presentation\Http\Controllers\Controller;

class IntroductionController extends Controller
{
    // Display the main introduction page
    public function index()
    {
        return view('pages.buddhist.introduction.index');
    }
}
