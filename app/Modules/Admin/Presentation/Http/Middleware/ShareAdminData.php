<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Middleware;

use App\Modules\Admin\Application\Contracts\Repositories\TempleInfoRepositoryInterface;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class ShareAdminData
{
    public function __construct(
        protected TempleInfoRepositoryInterface $templeInfoRepo
    ) {}

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $sharingData = $this->templeInfoRepo->get();

        View::share('sharingData', $sharingData);

        return $next($request);
    }
}
