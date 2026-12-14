<?php

namespace App\Modules\User\Presentation\Http\Controllers\Website\Privacy;

use App\Models\Page;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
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
        $page = Page::where('id', 'privacy-policy')
            ->where('is_active', true)
            ->firstOrCreate([
                'id' => 'privacy-policy',
            ], [
                'title' => 'Quyền riêng tư',
                'slug' => 'quyen-rieng-tu',
                'content' => 'Nội dung Chính sách bảo mật và quyền riêng tư đang được cập nhật...',
                'meta_title' => 'Quyền riêng tư',
                'meta_description' => 'Chính sách bảo mật và quyền riêng tư Chùa Long Khánh.',
                'is_active' => true,
                'is_system' => true,
                'version' => 'LK 0.0.0',
            ]);

        return view('pages.buddhist.privacy.index', compact('page'));
    }
}
