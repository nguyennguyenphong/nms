<?php

namespace App\Http\Controllers\Website\Terms;

use App\Http\Controllers\Controller;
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
        $page = Page::where('code', 'account-policy')
            ->where('is_active', 1)
            ->firstOrCreate([
                'code' => 'account-policy',
            ], [
                'title' => 'Chính sách tài khoản',
                'slug' => 'chinh-sach-tai-khoan',
                'content' => 'Nội dung Chính sách tài khoản đang được cập nhật...',
                'meta_title' => 'Chính sách tài khoản',
                'meta_description' => 'Chính sách tài khoản dành cho Phật tử Chùa Long Khánh.',
                'is_active' => 1,
                'is_system' => 1,
                'version' => 'LK 0.0.0',
            ]);

        return view('pages.buddhist.terms.index', compact('page'));
    }
}
