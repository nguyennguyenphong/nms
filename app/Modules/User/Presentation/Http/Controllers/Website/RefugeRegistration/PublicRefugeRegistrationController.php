<?php

declare(strict_types=1);

namespace App\Modules\User\Presentation\Http\Controllers\Website\RefugeRegistration;

use App\Models\Buddhist;
use App\Models\TempleRefugePeriod;
use App\Models\TempleRefugeRegistration;
use App\Modules\Admin\Application\Services\TempleRefugeRegistration\TempleRefugePeriodService;
use App\Modules\Admin\Presentation\Http\Requests\TempleRefugeRegistrations\TempleRefugeRegistrationRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use App\Modules\User\Presentation\Http\Requests\RefugeRegistration\PublicRefugeRegistrationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class PublicRefugeRegistrationController extends Controller
{
    public function __construct(
        private readonly TempleRefugePeriodService $periodService,
    ) {}

    public function index(): Response
    {
        $period = $this->periodService->getCurrentOpenPeriod();

        return Inertia::render('user/refuge-registration/index', [
            'openPeriod' => $period !== null ? $this->periodService->formatPeriod($period) : null,
            'genderOptions' => array_map(static fn (string $value): array => [
                'value' => $value,
                'label' => trans('admin.templeRefugeRegistrations.genders.'.$value),
            ], TempleRefugeRegistrationRequest::VALID_GENDERS),
            'urls' => [
                'store' => route('refuge-registration.store'),
                'home' => route('home.index'),
            ],
        ]);
    }

    public function store(PublicRefugeRegistrationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $userId = Auth::id();

        $result = DB::transaction(function () use ($data, $userId): string {
            $period = TempleRefugePeriod::query()
                ->currentlyOpen()
                ->orderByDesc('ceremony_date')
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

            if ($period === null) {
                return 'closed';
            }

            if ($period->max_participants !== null && $this->periodService->countActiveRegistrations($period) >= (int) $period->max_participants) {
                return 'full';
            }

            $duplicate = TempleRefugeRegistration::query()
                ->where('phone', $data['phone'])
                ->whereDate('ceremony_date', $period->ceremony_date)
                ->where('status', '!=', 'cancelled')
                ->exists();

            if ($duplicate) {
                return 'duplicate';
            }

            $buddhistId = $userId !== null
                ? Buddhist::query()->where('user_id', $userId)->value('id')
                : null;

            TempleRefugeRegistration::create([
                ...$data,
                'period_id' => $period->id,
                'ceremony_date' => $period->ceremony_date,
                'buddhist_id' => $buddhistId,
                'status' => 'pending',
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);

            return 'created';
        });

        if ($result !== 'created') {
            $errorKey = match ($result) {
                'duplicate' => 'admin.templeRefugeRegistrations.duplicateRegistration',
                'full' => 'admin.templeRefugeRegistrations.periodFull',
                default => 'admin.templeRefugeRegistrations.publicClosedMessage',
            };

            return redirect()->back()->withInput()->with([
                'type' => 'error',
                'message' => trans($errorKey),
            ]);
        }

        return redirect()->route('refuge-registration.index')->with([
            'type' => 'success',
            'message' => trans('admin.templeRefugeRegistrations.publicSuccessMessage'),
        ]);
    }
}
