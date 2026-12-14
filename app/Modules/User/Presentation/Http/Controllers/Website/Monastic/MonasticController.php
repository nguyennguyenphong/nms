<?php

namespace App\Modules\User\Presentation\Http\Controllers\Website\Monastic;

use App\Models\Monastic;
use App\Modules\Common\Presentation\Http\Controllers\Controller;

class MonasticController extends Controller
{
    /**
     * Display a listing of the resident monastics on the frontend.
     */
    public function index()
    {
        $monastics = Monastic::query()
            ->active()
            ->orderBy('display_order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        return view('pages.buddhist.monastic.index', compact('monastics'));
    }
}
