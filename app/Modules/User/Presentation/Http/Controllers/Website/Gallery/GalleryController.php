<?php

namespace App\Modules\User\Presentation\Http\Controllers\Website\Gallery;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class GalleryController extends Controller
{
    // Display the photo gallery (thư viện ảnh) page
    public function index(): Response
    {
        return Inertia::render('user/gallery/index');
    }
}
