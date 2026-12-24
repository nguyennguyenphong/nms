<?php

namespace App\Modules\User\Presentation\Http\Controllers\Website\Account;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AccountController extends Controller
{
    /**
     * Display the user account dashboard with the active tab.
     *
     * @param  string  $tab
     */
    public function index(Request $request, $tab = 'thong-tin-ca-nhan'): Response
    {
        $validTabs = [
            'thong-tin-ca-nhan' => 'profile',
            'the-chung-nhan-quy-y' => 'qualification',
            'khoa-tu-da-dang-ky' => 'retreats',
            'lich-su-cung-duong' => 'offerings',
            'mat-khau-bao-mat' => 'security',
        ];

        if (! array_key_exists($tab, $validTabs)) {
            abort(404);
        }

        $activeTab = $validTabs[$tab];

        return Inertia::render('user/account/index', [
            'activeTab' => $activeTab,
            'tab' => $tab,
        ]);
    }
}
