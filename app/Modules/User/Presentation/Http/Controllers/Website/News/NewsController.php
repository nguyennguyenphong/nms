<?php

namespace App\Modules\User\Presentation\Http\Controllers\Website\News;

use App\Modules\Common\Application\Services\TranslationService;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class NewsController extends Controller
{
    protected TranslationService $translationService;

    public function __construct(TranslationService $translationService)
    {
        $this->translationService = $translationService;
    }

    // Display posts page
    public function index(): Response
    {
        return Inertia::render('user/news/index');
    }

    // Display post detail page
    public function show($slug): Response
    {
        return Inertia::render('user/news/show', [
            'slug' => $slug,
        ]);
    }
}
