<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Account;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

/**
 * Controller for displaying the account creation page.
 */
class CreateAccountController extends Controller
{
    public function index(): View
    {
        return view('pages.admin.account.create');
    }
}
