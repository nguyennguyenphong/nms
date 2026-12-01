<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Account;

use App\Http\Controllers\Controller;

class ListAcountController extends Controller
{
    public function index()
    {
        return view('pages.admin.account.list');
    }
}
