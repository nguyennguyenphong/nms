<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\MediaFolder;

use App\Models\TempleMediaFolder;
use App\Modules\Admin\Application\UseCases\MediaFolder\CreateMediaFolderUseCase;
use App\Modules\Admin\Application\UseCases\MediaFolder\DeleteMediaFolderUseCase;
use App\Modules\Admin\Application\UseCases\MediaFolder\GetAllMediaFolderUseCase;
use App\Modules\Admin\Application\UseCases\MediaFolder\GetMediaFolderDetailUseCase;
use App\Modules\Admin\Application\UseCases\MediaFolder\UpdateMediaFolderUseCase;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\MediaFolder\MediaFolderRequest;
use App\Modules\Admin\Presentation\ViewModels\MediaFolder\MediaFolderViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Controller for managing Media Folders.
 */
class MediaFolderController extends Controller
{
    public function __construct(
        protected readonly CreateMediaFolderUseCase $createUseCase,
        protected readonly GetAllMediaFolderUseCase $getAllUseCase,
        protected readonly GetMediaFolderDetailUseCase $getDetailUseCase,
        protected readonly UpdateMediaFolderUseCase $updateUseCase,
        protected readonly DeleteMediaFolderUseCase $deleteUseCase,
    ) {}

    public function index(Request $request): View
    {
        $filters = [
            'search' => $request->query('search'),
            'sort_by' => $request->query('sort_by', 'id'),
            'sort_dir' => $request->query('sort_dir', 'desc'),
            'per_page' => $request->query('per_page', 10),
        ];

        $paginator = $this->getAllUseCase->execute($filters);
        $paginator->through(fn ($entity) => MediaFolderViewModel::fromEntity($entity));

        $totalFolders = TempleMediaFolder::count();
        $totalDeletedData = TempleMediaFolder::onlyTrashed()->count();
        $currentTime = now()->format('H:i d-m-Y');

        return view('pages.admin.media-folder.index', [
            'items' => $paginator,
            'totalFolders' => $totalFolders,
            'totalDeletedData' => $totalDeletedData,
            'currentTime' => $currentTime,
        ]);
    }

    public function create(): View
    {
        $folders = $this->getAllUseCase->getAll();
        $foldersViewModels = array_map(fn ($entity) => MediaFolderViewModel::fromEntity($entity), $folders);

        return view('pages.admin.media-folder.create', [
            'folders' => $foldersViewModels,
        ]);
    }

    public function store(MediaFolderRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $this->createUseCase->execute($data);

        return redirect()->route('admin.media-folder.index')->with('toast', [
            'type' => 'success',
            'message' => 'Tạo thành công!',
        ]);
    }

    public function show(int $id): View|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($id);
            $viewModel = MediaFolderViewModel::fromEntity($entity);

            $folders = $this->getAllUseCase->getAll();
            $foldersViewModels = array_map(fn ($folder) => MediaFolderViewModel::fromEntity($folder), $folders);

            return view('pages.admin.media-folder.show', [
                'item' => $viewModel,
                'folders' => $foldersViewModels,
            ]);
        } catch (NotFoundException $exception) {
            return redirect()->route('admin.media-folder.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy thư mục hoặc thư mục đã bị xóa.',
            ]);
        }
    }

    public function update(MediaFolderRequest $request, int $id): RedirectResponse
    {
        try {
            $data = $request->validated();
            $this->updateUseCase->execute($id, $data);

            return redirect()->back()->with('toast', [
                'type' => 'success',
                'message' => 'Cập nhật thành công!',
            ]);
        } catch (NotFoundException $exception) {
            return redirect()->route('admin.media-folder.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy thư mục hoặc thư mục đã bị xóa.',
            ]);
        }
    }

    public function confirmDelete(int $id): View|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($id);
            $viewModel = MediaFolderViewModel::fromEntity($entity);

            return view('pages.admin.media-folder.delete', [
                'item' => $viewModel,
            ]);
        } catch (NotFoundException $exception) {
            return redirect()->route('admin.media-folder.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy thư mục hoặc thư mục đã bị xóa.',
            ]);
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->deleteUseCase->execute($id);

            return redirect()->route('admin.media-folder.index')->with('toast', [
                'type' => 'success',
                'message' => 'Xóa thành công!',
            ]);
        } catch (NotFoundException $exception) {
            return redirect()->route('admin.media-folder.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy thư mục hoặc thư mục đã bị xóa.',
            ]);
        }
    }
}
