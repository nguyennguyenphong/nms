<?php

namespace App\Http\Controllers\Website\Introduction;

use App\Http\Controllers\Controller;

class IntroductionController extends Controller
{
    // Display the main introduction page
    public function index()
    {
        return view('pages.buddhist.introduction.index');
    }
}
