<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Account;

use App\Http\Controllers\Controller;

class CreateAccountController extends Controller
{
    public function index()
    {
        return view('pages.admin.account.create');
    }
}
