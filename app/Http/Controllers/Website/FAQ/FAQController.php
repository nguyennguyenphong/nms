<?php

namespace App\Http\Controllers\Website\FAQ;

use App\Http\Controllers\Controller;

class FAQController extends Controller
{
    // Display the FAQ (hỏi đáp) page
    public function index()
    {
        return view('pages.buddhist.faq.index');
    }
}
