<?php

namespace App\Modules\User\Presentation\Http\Controllers\Website\FAQ;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class FAQController extends Controller
{
    // Display the FAQ (hỏi đáp) page
    public function index(): Response
    {
        return Inertia::render('user/faq/index');
    }
}
