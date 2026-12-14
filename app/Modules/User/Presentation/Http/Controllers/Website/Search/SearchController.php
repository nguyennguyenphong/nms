<?php

namespace App\Modules\User\Presentation\Http\Controllers\Website\Search;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    // Display search results
    public function index(Request $request)
    {
        $query = $request->input('q', '');

        return view('pages.buddhist.search.index', compact('query'));
    }
}
