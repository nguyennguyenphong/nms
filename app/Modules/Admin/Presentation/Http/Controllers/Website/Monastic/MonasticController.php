<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Monastic;

use App\Modules\Admin\Application\Services\Monastic\MonasticDataTableService;
use App\Modules\Admin\Application\Services\User\UserService;
use App\Modules\Admin\Application\UseCases\Monastic\CreateMonasticUseCase;
use App\Modules\Admin\Application\UseCases\Monastic\DeleteMonasticUseCase;
use App\Modules\Admin\Application\UseCases\Monastic\GetAllMonasticUseCase;
use App\Modules\Admin\Application\UseCases\Monastic\GetMonasticDetailUseCase;
use App\Modules\Admin\Application\UseCases\Monastic\GetTotalDeletedMonasticsUseCase;
use App\Modules\Admin\Application\UseCases\Monastic\GetTotalHiddenMonasticsUseCase;
use App\Modules\Admin\Application\UseCases\Monastic\GetTotalMonasticsUseCase;
use App\Modules\Admin\Application\UseCases\Monastic\UpdateMonasticUseCase;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\Monastic\MonasticRequest;
use App\Modules\Admin\Presentation\ViewModels\Monastic\MonasticViewModel;
use App\Modules\Common\Infrastructure\Support\MediaStorage;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MonasticController extends Controller
{
    public function __construct(
        private readonly CreateMonasticUseCase $createMonasticUseCase,
        private readonly GetAllMonasticUseCase $getAllMonasticUseCase,
        private readonly GetMonasticDetailUseCase $getMonasticDetailUseCase,
        private readonly UpdateMonasticUseCase $updateMonasticUseCase,
        private readonly DeleteMonasticUseCase $deleteMonasticUseCase,
        private readonly GetTotalMonasticsUseCase $getTotalMonasticsUseCase,
        private readonly GetTotalDeletedMonasticsUseCase $getTotalDeletedMonasticsUseCase,
        private readonly GetTotalHiddenMonasticsUseCase $getTotalHiddenMonasticsUseCase,
        private readonly UserService $userService,
        private readonly MonasticDataTableService $dataTableService,
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json') {
            return response()->json($this->dataTableService->handle($request));
        }

        $filters = $this->dataTableService->filters($request);

        $paginator = $this->getAllMonasticUseCase->execute($filters);
        $paginator->through(fn ($entity) => MonasticViewModel::fromEntity($entity));

        $currentTime = Carbon::now()->format('d-m-Y H:i');
        $totalActive = $this->getTotalMonasticsUseCase->execute();
        $totalDeleted = $this->getTotalDeletedMonasticsUseCase->execute();
        $totalInactive = $this->getTotalHiddenMonasticsUseCase->execute();

        return view('pages.admin.monastic.index', [
            'monastics' => $paginator,
            'currentTime' => $currentTime,
            'totalActive' => $totalActive,
            'totalDeleted' => $totalDeleted,
            'totalInactive' => $totalInactive,
        ]);
    }

    public function create(): View
    {
        $users = $this->userService->getAll();

        return view('pages.admin.monastic.create', compact('users'));
    }

    public function edit(int $id): View|RedirectResponse
    {
        try {
            $entity = $this->getMonasticDetailUseCase->execute($id);
            $viewModel = MonasticViewModel::fromEntity($entity);
            $users = $this->userService->getAll();

            return view('pages.admin.monastic.show', [
                'monastic' => $viewModel,
                'users' => $users,
            ]);
        } catch (ConcurrencyException $exception) {
            return redirect()->back()->withInput()->with('toast', [
                'type' => 'error',
                'message' => $exception->getMessage(),
            ]);
        } catch (NotFoundException $exception) {
            return redirect()->route('admin.monastic.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy hồ sơ tăng ni hoặc đã bị xóa.',
            ]);
        }
    }

    public function store(MonasticRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('avatar')) {
            $path = MediaStorage::store($request->file('avatar'), 'monastics');
            if ($path === false) {
                throw new \RuntimeException('Unable to store the monastic avatar.');
            }
            $data['avatar'] = $path;
        }

        $this->createMonasticUseCase->execute($data);

        return redirect()
            ->route('admin.monastic.index')
            ->with('toast', [
                'type' => 'success',
                'message' => 'Tạo hồ sơ tăng ni thành công.',
            ]);
    }

    public function update(MonasticRequest $request, int $id): RedirectResponse
    {
        try {
            $data = $request->validated();
            $existing = $this->getMonasticDetailUseCase->execute($id);

            if ($request->hasFile('avatar')) {
                $uploadedAvatar = $request->file('avatar');
                $existingAvatar = $existing->getAvatar();
                $isSameAvatar = false;

                if ($existingAvatar) {
                    $cleanPath = ltrim(str_replace('storage/', '', $existingAvatar), '/');
                    $disk = Storage::disk('public');

                    if ($disk->exists($cleanPath)) {
                        $uploadedHash = md5_file($uploadedAvatar->getRealPath());
                        $existingHash = md5_file($disk->path($cleanPath));
                        $isSameAvatar = $uploadedHash !== false
                            && $existingHash !== false
                            && hash_equals($existingHash, $uploadedHash);
                    }
                }

                if ($isSameAvatar) {
                    $data['avatar'] = $existingAvatar;
                } else {
                    $path = MediaStorage::store($uploadedAvatar, 'monastics');
                    if ($path === false) {
                        throw new \RuntimeException('Unable to store the monastic avatar.');
                    }
                    $data['avatar'] = $path;
                }
            } elseif (! empty($data['remove_avatar'])) {
                $data['avatar'] = null;
            }

            $result = $this->updateMonasticUseCase->execute($id, $data);

            $response = $result->isDirty
                ? redirect()
                    ->back()
                    ->with('toast', [
                        'type' => 'success',
                        'message' => 'Cập nhật hồ sơ tăng ni thành công.',
                    ])
                : redirect()
                    ->back()
                    ->with('toast', [
                        'type' => 'info',
                        'message' => 'Không có dữ liệu nào thay đổi.',
                    ]);

            return $response;
        } catch (ConcurrencyException $exception) {
            return redirect()->back()->withInput()->with('toast', [
                'type' => 'error',
                'message' => $exception->getMessage(),
            ]);
        } catch (NotFoundException $exception) {
            return redirect()->route('admin.monastic.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy hồ sơ tăng ni hoặc đã bị xóa.',
            ]);
        }
    }

    public function confirmDelete(int $id): View|RedirectResponse
    {
        try {
            $entity = $this->getMonasticDetailUseCase->execute($id);
            $viewModel = MonasticViewModel::fromEntity($entity);

            return view('pages.admin.monastic.delete', [
                'monastic' => $viewModel,
            ]);
        } catch (ConcurrencyException $exception) {
            return redirect()->back()->withInput()->with('toast', [
                'type' => 'error',
                'message' => $exception->getMessage(),
            ]);
        } catch (NotFoundException $exception) {
            return redirect()->route('admin.monastic.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy hồ sơ tăng ni hoặc đã bị xóa.',
            ]);
        }
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'confirmation' => ['required', 'in:ARCHIVE MONASTIC'],
        ], [
            'confirmation.required' => 'Vui lòng nhập cụm từ xác nhận lưu trữ hồ sơ.',
            'confirmation.in' => 'Cụm từ xác nhận không chính xác.',
        ]);

        try {
            $this->deleteMonasticUseCase->execute($id);

            return redirect()
                ->route('admin.monastic.index')
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Xóa hồ sơ tăng ni thành công.',
                ]);
        } catch (ConcurrencyException $exception) {
            return redirect()->back()->withInput()->with('toast', [
                'type' => 'error',
                'message' => $exception->getMessage(),
            ]);
        } catch (NotFoundException $exception) {
            return redirect()->route('admin.monastic.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy hồ sơ tăng ni hoặc đã bị xóa.',
            ]);
        }
    }
}
