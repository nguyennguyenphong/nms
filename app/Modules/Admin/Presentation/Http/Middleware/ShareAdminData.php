<?php

namespace App\Modules\Admin\Presentation\Http\Middleware;

use App\Modules\Admin\Application\Contracts\Repositories\TempleInfoRepositoryInterface;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class ShareAdminData
{
    /**
     * @var TempleInfoRepositoryInterface
     */
    protected $templeInfoRepo;

    /**
     * Summary of __construct
     */
    public function __construct(TempleInfoRepositoryInterface $templeInfoRepo)
    {
        $this->templeInfoRepo = $templeInfoRepo;
    }

    /**
     * Summary of handle
     */
    public function handle(Request $request, Closure $next)
    {
        $sharingData = $this->templeInfoRepo->get();

        View::share('sharingData', $sharingData);

        return $next($request);
    }
}
