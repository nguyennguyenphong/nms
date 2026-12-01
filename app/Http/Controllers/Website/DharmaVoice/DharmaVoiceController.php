<?php

namespace App\Http\Controllers\Website\DharmaVoice;

use App\Http\Controllers\Controller;

class DharmaVoiceController extends Controller
{
    // Display the dharma voice (pháp âm) page
    public function index()
    {
        return view('pages.buddhist.dharma-voice.index');
    }
}
