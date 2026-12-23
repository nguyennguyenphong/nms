<?php

declare(strict_types=1);

namespace App\Modules\User\Presentation\Http\Controllers\Website\VolunteerRegistration;

use App\Models\Buddhist;
use App\Models\VolunteerTeam;
use App\Models\VolunteerTeamMember;
use App\Modules\Admin\Application\Services\VolunteerTeam\VolunteerTeamManagementService;
use App\Modules\Admin\Presentation\Http\Requests\TempleRefugeRegistrations\TempleRefugeRegistrationRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use App\Modules\User\Presentation\Http\Requests\VolunteerRegistration\PublicVolunteerRegistrationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class PublicVolunteerRegistrationController extends Controller
{
    public function __construct(
        private readonly VolunteerTeamManagementService $teamService,
    ) {}

    public function index(): Response
    {
        return Inertia::render('user/volunteer-registration/index', [
            'openTeams' => $this->teamService->getCurrentlyOpenTeams(),
            'genderOptions' => array_map(static fn (string $value): array => [
                'value' => $value,
                'label' => trans('admin.templeRefugeRegistrations.genders.'.$value),
            ], TempleRefugeRegistrationRequest::VALID_GENDERS),
            'urls' => [
                'store' => route('volunteer-registration.store'),
                'home' => route('home.index'),
            ],
        ]);
    }

    public function store(PublicVolunteerRegistrationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $userId = Auth::id();

        $result = DB::transaction(function () use ($data, $userId): string {
            $team = VolunteerTeam::query()
                ->currentlyOpenRegistration()
                ->whereKey((int) $data['team_id'])
                ->lockForUpdate()
                ->first();

            if ($team === null) {
                return 'closed';
            }

            if ($team->max_members !== null && $this->countActiveMembers($team) >= (int) $team->max_members) {
                return 'full';
            }

            $buddhist = $this->resolveBuddhist($data, $userId);
            $alreadyJoined = VolunteerTeamMember::query()
                ->where('team_id', $team->id)
                ->where('buddhist_id', $buddhist->id)
                ->exists();

            if ($alreadyJoined) {
                return 'duplicate';
            }

            VolunteerTeamMember::create([
                'team_id' => $team->id,
                'buddhist_id' => $buddhist->id,
                'joined_at' => now()->toDateString(),
                'is_active' => true,
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);

            return 'created';
        });

        if ($result !== 'created') {
            $errorKey = match ($result) {
                'duplicate' => 'admin.volunteerTeams.publicDuplicateMember',
                'full' => 'admin.volunteerTeams.publicTeamFull',
                default => 'admin.volunteerTeams.publicTeamClosed',
            };

            return redirect()->back()->withInput()->with([
                'type' => 'error',
                'message' => trans($errorKey),
            ]);
        }

        return redirect()->route('volunteer-registration.index')->with([
            'type' => 'success',
            'message' => trans('admin.volunteerTeams.publicSuccessMessage'),
        ]);
    }

    private function countActiveMembers(VolunteerTeam $team): int
    {
        return VolunteerTeamMember::query()
            ->where('team_id', $team->id)
            ->where('is_active', true)
            ->whereNull('left_at')
            ->count();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function resolveBuddhist(array $data, ?int $userId): Buddhist
    {
        $existing = $userId !== null
            ? Buddhist::query()->where('user_id', $userId)->first()
            : null;

        if ($existing !== null) {
            return $existing;
        }

        $genderCode = match ($data['gender'] ?? 'male') {
            'female' => 2,
            'other' => 3,
            default => 1,
        };

        return Buddhist::create([
            'user_id' => $userId,
            'full_name' => $data['full_name'],
            'dharma_name' => $data['dharma_name'] ?? null,
            'gender' => $genderCode,
            'date_of_birth' => $data['date_of_birth'] ?? null,
            'address' => $data['address'] ?? null,
            'volunteer_skills' => $data['volunteer_skills'] ?? null,
            'member_status' => true,
            'created_by' => $userId,
            'updated_by' => $userId,
        ]);
    }
}
