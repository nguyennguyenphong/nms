<?php

namespace App\Modules\User\Presentation\Http\Controllers\Website\DharmaVoice;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class DharmaVoiceController extends Controller
{
    // Display the dharma voice (pháp âm) page
    public function index(): Response
    {
        return Inertia::render('user/dharma-voice/index');
    }
}
