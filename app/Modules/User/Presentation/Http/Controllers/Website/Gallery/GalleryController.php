<?php

namespace App\Modules\User\Presentation\Http\Controllers\Website\Gallery;

use App\Modules\Common\Presentation\Http\Controllers\Controller;

class GalleryController extends Controller
{
    // Display the photo gallery (thư viện ảnh) page
    public function index()
    {
        return view('pages.buddhist.gallery.index');
    }
}
