<?php

namespace App\Modules\User\Presentation\Http\Controllers\Website\Terms;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\View\View;

class TermsController extends Controller
{
    /**
     * Display the terms of use / account policy page.
     *
     * @return View
     */
    public function index()
    {
        $page = Page::where('id', 'account-policy')
            ->where('is_active', true)
            ->firstOrCreate([
                'id' => 'account-policy',
            ], [
                'title' => 'Chính sách tài khoản',
                'slug' => 'chinh-sach-tai-khoan',
                'content' => 'Nội dung Chính sách tài khoản đang được cập nhật...',
                'meta_title' => 'Chính sách tài khoản',
                'meta_description' => 'Chính sách tài khoản dành cho Phật tử Chùa Long Khánh.',
                'is_active' => true,
                'is_system' => true,
                'version' => 'LK 0.0.0',
            ]);

        return view('pages.buddhist.terms.index', compact('page'));
    }
}
