<?php

namespace App\Modules\User\Presentation\Http\Controllers\Website\Terms;

use App\Models\Page;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class TermsController extends Controller
{
    /**
     * Display the terms of use / account policy page.
     */
    public function index(): Response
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

        return Inertia::render('user/legal/terms', [
            'page' => $page,
        ]);
    }
}
