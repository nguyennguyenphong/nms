<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Buddhist;

use App\Modules\Admin\Application\Services\User\UserService;
use App\Modules\Admin\Application\UseCases\Buddhist\CreateBuddhistUseCase;
use App\Modules\Admin\Application\UseCases\Buddhist\DeleteBuddhistUseCase;
use App\Modules\Admin\Application\UseCases\Buddhist\GetAllBuddhistUseCase;
use App\Modules\Admin\Application\UseCases\Buddhist\GetBuddhistDetailUseCase;
use App\Modules\Admin\Application\UseCases\Buddhist\GetTotalBuddhistsUseCase;
use App\Modules\Admin\Application\UseCases\Buddhist\GetTotalDeletedBuddhistsUseCase;
use App\Modules\Admin\Application\UseCases\Buddhist\GetTotalHiddenBuddhistsUseCase;
use App\Modules\Admin\Application\UseCases\Buddhist\UpdateBuddhistUseCase;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\Buddhist\BuddhistRequest;
use App\Modules\Admin\Presentation\ViewModels\Buddhist\BuddhistViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Controller for managing Buddhist profiles.
 */
class BuddhistController extends Controller
{
    public function __construct(
        private readonly CreateBuddhistUseCase $createBuddhistUseCase,
        private readonly GetAllBuddhistUseCase $getAllBuddhistUseCase,
        private readonly GetBuddhistDetailUseCase $getBuddhistDetailUseCase,
        private readonly UpdateBuddhistUseCase $updateBuddhistUseCase,
        private readonly DeleteBuddhistUseCase $deleteBuddhistUseCase,
        private readonly GetTotalBuddhistsUseCase $getTotalBuddhistsUseCase,
        private readonly GetTotalDeletedBuddhistsUseCase $getTotalDeletedBuddhistsUseCase,
        private readonly GetTotalHiddenBuddhistsUseCase $getTotalHiddenBuddhistsUseCase,
        private readonly UserService $userService,
    ) {}

    public function index(Request $request): View
    {
        $filters = [
            'search' => $request->query('search'),
            'sort_by' => $request->query('sort_by', 'id'),
            'sort_dir' => $request->query('sort_dir', 'desc'),
            'per_page' => $request->query('per_page', 10),
        ];

        $paginator = $this->getAllBuddhistUseCase->execute($filters);
        $paginator->through(fn ($entity) => BuddhistViewModel::fromEntity($entity));

        $currentTime = Carbon::now()->format('d-m-Y H:i');
        $totalActive = $this->getTotalBuddhistsUseCase->execute();
        $totalDeleted = $this->getTotalDeletedBuddhistsUseCase->execute();
        $totalInactive = $this->getTotalHiddenBuddhistsUseCase->execute();

        return view('pages.admin.buddhist.index', [
            'buddhists' => $paginator,
            'currentTime' => $currentTime,
            'totalActive' => $totalActive,
            'totalDeleted' => $totalDeleted,
            'totalInactive' => $totalInactive,
        ]);
    }

    public function create(): View
    {
        $users = $this->userService->getAll();

        return view('pages.admin.buddhist.create', compact('users'));
    }

    public function edit(int $id): View|RedirectResponse
    {
        try {
            $entity = $this->getBuddhistDetailUseCase->execute($id);
            $viewModel = BuddhistViewModel::fromEntity($entity);
            $users = $this->userService->getAll();

            return view('pages.admin.buddhist.edit', [
                'buddhist' => $viewModel,
                'users' => $users,
            ]);
        } catch (NotFoundException $exception) {
            return redirect()->route('admin.buddhist.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy hồ sơ phật tử hoặc đã bị xóa.',
            ]);
        }
    }

    public function store(BuddhistRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $this->createBuddhistUseCase->execute($data);

        return redirect()
            ->route('admin.buddhist.index')
            ->with('toast', [
                'type' => 'success',
                'message' => 'Tạo hồ sơ phật tử thành công.',
            ]);
    }

    public function update(BuddhistRequest $request, int $id): RedirectResponse
    {
        try {
            $data = $request->validated();
            $result = $this->updateBuddhistUseCase->execute($id, $data);

            if (! $result->isDirty) {
                return redirect()
                    ->back()
                    ->with('toast', [
                        'type' => 'info',
                        'message' => 'Không có dữ liệu nào thay đổi.',
                    ]);
            }

            return redirect()
                ->back()
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Cập nhật hồ sơ phật tử thành công.',
                ]);
        } catch (NotFoundException $exception) {
            return redirect()->route('admin.buddhist.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy hồ sơ phật tử hoặc đã bị xóa.',
            ]);
        }
    }

    public function confirmDelete(int $id): View|RedirectResponse
    {
        try {
            $entity = $this->getBuddhistDetailUseCase->execute($id);
            $viewModel = BuddhistViewModel::fromEntity($entity);

            return view('pages.admin.buddhist.delete', [
                'buddhist' => $viewModel,
            ]);
        } catch (NotFoundException $exception) {
            return redirect()->route('admin.buddhist.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy hồ sơ phật tử hoặc đã bị xóa.',
            ]);
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->deleteBuddhistUseCase->execute($id);

            return redirect()
                ->route('admin.buddhist.index')
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Xóa hồ sơ phật tử thành công.',
                ]);
        } catch (NotFoundException $exception) {
            return redirect()->route('admin.buddhist.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy hồ sơ phật tử hoặc đã bị xóa.',
            ]);
        }
    }
}
