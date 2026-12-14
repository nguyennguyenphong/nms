<?php

namespace App\Modules\User\Presentation\Http\Controllers\Website\News;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use App\Modules\Common\Application\Services\TranslationService;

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
