<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\Admin\Application\UseCases\User\CreateUserUseCase;
use App\Modules\Admin\Application\UseCases\User\DeleteUserUseCase;
use App\Modules\Admin\Application\UseCases\User\GetAllUserUseCase;
use App\Modules\Admin\Application\UseCases\User\GetUserDetailUseCase;
use App\Modules\Admin\Application\UseCases\User\UpdateUserUseCase;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\User\UserRequest;
use App\Modules\Admin\Presentation\ViewModels\User\UserViewModel;
use App\Support\MediaStorage;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected CreateUserUseCase $createUseCase;

    protected GetAllUserUseCase $getAllUseCase;

    protected GetUserDetailUseCase $getDetailUseCase;

    protected UpdateUserUseCase $updateUseCase;

    protected DeleteUserUseCase $deleteUseCase;

    public function __construct(
        CreateUserUseCase $createUseCase,
        GetAllUserUseCase $getAllUseCase,
        GetUserDetailUseCase $getDetailUseCase,
        UpdateUserUseCase $updateUseCase,
        DeleteUserUseCase $deleteUseCase
    ) {
        $this->createUseCase = $createUseCase;
        $this->getAllUseCase = $getAllUseCase;
        $this->getDetailUseCase = $getDetailUseCase;
        $this->updateUseCase = $updateUseCase;
        $this->deleteUseCase = $deleteUseCase;
    }

    public function index(Request $request)
    {
        $filters = [
            'search' => $request->query('search'),
            'is_active' => $request->query('is_active'),
            'sort_by' => $request->query('sort_by', 'id'),
            'sort_dir' => $request->query('sort_dir', 'desc'),
            'per_page' => $request->query('per_page', 10),
        ];

        $paginator = $this->getAllUseCase->execute($filters);
        $paginator->through(function ($entity) {
            $viewModel = UserViewModel::fromEntity($entity);
            $userModel = User::with('roles')->where('id', $entity->getId())->first();
            $viewModel->roles = $userModel ? $userModel->roles->pluck('name')->toArray() : [];

            return $viewModel;
        });

        $totalUsers = User::count();
        $totalDeletedData = User::onlyTrashed()->count();
        $totalHiddenData = User::where('is_active', false)->count();
        $currentTime = now()->format('H:i d-m-Y');

        return view('pages.admin.user.index', [
            'items' => $paginator,
            'totalUsers' => $totalUsers,
            'totalDeletedData' => $totalDeletedData,
            'totalHiddenData' => $totalHiddenData,
            'currentTime' => $currentTime,
        ]);
    }

    public function create()
    {
        return view('pages.admin.user.create');
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if ($request->hasFile('user_avatar')) {
            $data['user_avatar'] = MediaStorage::store($request->file('user_avatar'), 'uploads/users/avatars');
        }
        if ($request->hasFile('image_qr')) {
            $data['image_qr'] = MediaStorage::store($request->file('image_qr'), 'uploads/users/qrs');
        }

        $this->createUseCase->execute($data);

        return redirect()->route('admin.user.list')->with('toast', [
            'type' => 'success',
            'message' => 'Tạo thành công!',
        ]);
    }

    public function show(int $id)
    {
        try {
            $entity = $this->getDetailUseCase->execute($id);
            $viewModel = UserViewModel::fromEntity($entity);

            return view('pages.admin.user.show', [
                'item' => $viewModel,
            ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.user.list')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy tài khoản hoặc tài khoản đã bị xóa.',
            ]);
        }
    }

    public function update(UserRequest $request, int $id): RedirectResponse
    {
        try {
            $data = $request->validated();
            if ($request->hasFile('user_avatar')) {
                $data['user_avatar'] = MediaStorage::store($request->file('user_avatar'), 'uploads/users/avatars');
            }
            if ($request->hasFile('image_qr')) {
                $data['image_qr'] = MediaStorage::store($request->file('image_qr'), 'uploads/users/qrs');
            }

            $this->updateUseCase->execute($id, $data);

            return redirect()->back()->with('toast', [
                'type' => 'success',
                'message' => 'Cập nhật thành công!',
            ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.user.list')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy tài khoản hoặc tài khoản đã bị xóa.',
            ]);
        }
    }

    public function confirmDelete(int $id)
    {
        try {
            $entity = $this->getDetailUseCase->execute($id);
            $viewModel = UserViewModel::fromEntity($entity);

            return view('pages.admin.user.delete', [
                'item' => $viewModel,
            ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.user.list')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy tài khoản hoặc tài khoản đã bị xóa.',
            ]);
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->deleteUseCase->execute($id);

            return redirect()->route('admin.user.list')->with('toast', [
                'type' => 'success',
                'message' => 'Xóa thành công!',
            ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.user.list')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy tài khoản hoặc tài khoản đã bị xóa.',
            ]);
        }
    }

    public function lockUser(Request $request, int $id): RedirectResponse
    {
        try {
            $request->validate([
                'is_active' => 'required|boolean',
                'locked_until' => 'nullable|date',
            ], [
                'is_active.boolean' => 'Trạng thái tài khoản không hợp lệ.',
                'locked_until.date' => 'Thời gian khóa tài khoản không đúng định dạng ngày tháng.',
            ]);

            $user = User::where('id', $id)->firstOrFail();

            $lockedUntil = $request->input('locked_until');

            $updateData = [
                'is_active' => $request->boolean('is_active'),
            ];

            if (! empty($lockedUntil)) {
                $updateData['locked_until'] = Carbon::parse($lockedUntil);
            } else {
                $updateData['locked_until'] = null;
            }

            $user->update($updateData);

            return redirect()->route('admin.user.list')->with('toast', [
                'type' => 'success',
                'message' => 'Cập nhật trạng thái khóa tài khoản thành công!',
            ]);
        } catch (\Exception $e) {
            return redirect()->route('admin.user.list')->with('toast', [
                'type' => 'error',
                'message' => 'Lỗi: '.$e->getMessage(),
            ]);
        }
    }
}
