<?php

namespace App\Modules\User\Presentation\Http\Controllers\Website\FAQ;

use App\Modules\Common\Presentation\Http\Controllers\Controller;

class FAQController extends Controller
{
    // Display the FAQ (hỏi đáp) page
    public function index()
    {
        return view('pages.buddhist.faq.index');
    }
}
