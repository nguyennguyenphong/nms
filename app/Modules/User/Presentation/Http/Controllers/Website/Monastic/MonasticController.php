<?php

namespace App\Modules\User\Presentation\Http\Controllers\Website\Monastic;

use App\Models\Monastic;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class MonasticController extends Controller
{
    /**
     * Display a listing of the resident monastics on the frontend.
     */
    public function index(): Response
    {
        $monastics = Monastic::query()
            ->active()
            ->orderBy('display_order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        return Inertia::render('user/monastic/index', [
            'monastics' => $monastics,
        ]);
    }
}
