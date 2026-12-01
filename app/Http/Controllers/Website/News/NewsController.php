<?php

namespace App\Http\Controllers\Website\News;

use App\Http\Controllers\Controller;
use App\Services\TranslationService;

class NewsController extends Controller
{
    protected TranslationService $translationService;

    public function __construct(TranslationService $translationService)
    {
        $this->translationService = $translationService;
    }

    // Display posts page
    public function index()
    {
        return view('pages.buddhist.news.index');
    }

    // Display post detail page
    public function show($slug)
    {
        return view('pages.buddhist.news.show');
    }
}
