<?php

namespace App\Modules\User\Presentation\Http\Controllers\Website\Search;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SearchController extends Controller
{
    // Display search results
    public function index(Request $request): Response
    {
        $query = $request->input('q', '');

        return Inertia::render('user/search/index', [
            'query' => $query,
        ]);
    }
}
