<?php

namespace App\Http\Controllers\Website\Privacy;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\View\View;

class PrivacyController extends Controller
{
    /**
     * Display the privacy policy page.
     *
     * @return View
     */
    public function index()
    {
        $page = Page::where('code', 'privacy-policy')
            ->where('is_active', 1)
            ->firstOrCreate([
                'code' => 'privacy-policy',
            ], [
                'title' => 'Quyền riêng tư',
                'slug' => 'quyen-rieng-tu',
                'content' => 'Nội dung Chính sách bảo mật và quyền riêng tư đang được cập nhật...',
                'meta_title' => 'Quyền riêng tư',
                'meta_description' => 'Chính sách bảo mật và quyền riêng tư Chùa Long Khánh.',
                'is_active' => 1,
                'is_system' => 1,
                'version' => 'LK 0.0.0',
            ]);

        return view('pages.buddhist.privacy.index', compact('page'));
    }
}
