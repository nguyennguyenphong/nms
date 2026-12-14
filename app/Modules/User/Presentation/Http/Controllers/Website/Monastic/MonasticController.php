<?php

namespace App\Modules\User\Presentation\Http\Controllers\Website\Monastic;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use App\Models\Monastic;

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
