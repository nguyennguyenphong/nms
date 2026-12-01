<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\MediaFolder;

use App\Http\Controllers\Controller;
use App\Models\TempleMediaFolder;
use App\Modules\Admin\Application\UseCases\MediaFolder\CreateMediaFolderUseCase;
use App\Modules\Admin\Application\UseCases\MediaFolder\DeleteMediaFolderUseCase;
use App\Modules\Admin\Application\UseCases\MediaFolder\GetAllMediaFolderUseCase;
use App\Modules\Admin\Application\UseCases\MediaFolder\GetMediaFolderDetailUseCase;
use App\Modules\Admin\Application\UseCases\MediaFolder\UpdateMediaFolderUseCase;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\MediaFolder\MediaFolderRequest;
use App\Modules\Admin\Presentation\ViewModels\MediaFolder\MediaFolderViewModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MediaFolderController extends Controller
{
    protected CreateMediaFolderUseCase $createUseCase;

    protected GetAllMediaFolderUseCase $getAllUseCase;

    protected GetMediaFolderDetailUseCase $getDetailUseCase;

    protected UpdateMediaFolderUseCase $updateUseCase;

    protected DeleteMediaFolderUseCase $deleteUseCase;

    public function __construct(
        CreateMediaFolderUseCase $createUseCase,
        GetAllMediaFolderUseCase $getAllUseCase,
        GetMediaFolderDetailUseCase $getDetailUseCase,
        UpdateMediaFolderUseCase $updateUseCase,
        DeleteMediaFolderUseCase $deleteUseCase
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

    public function create()
    {
        $folders = $this->getAllUseCase->getAll();
        $foldersViewModels = array_map(fn ($e) => MediaFolderViewModel::fromEntity($e), $folders);

        return view('pages.admin.media-folder.create', [
            'folders' => $foldersViewModels,
        ]);
    }

    public function store(MediaFolderRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $this->createUseCase->execute($data);

        return redirect()->route('admin.media-folder.list')->with('toast', [
            'type' => 'success',
            'message' => 'Tạo thành công!',
        ]);
    }

    public function show(string $code)
    {
        try {
            $entity = $this->getDetailUseCase->execute($code);
            $viewModel = MediaFolderViewModel::fromEntity($entity);

            $folders = $this->getAllUseCase->getAll();
            $foldersViewModels = array_map(fn ($e) => MediaFolderViewModel::fromEntity($e), $folders);

            return view('pages.admin.media-folder.show', [
                'item' => $viewModel,
                'folders' => $foldersViewModels,
            ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.media-folder.list')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy thư mục hoặc thư mục đã bị xóa.',
            ]);
        }
    }

    public function update(MediaFolderRequest $request, string $code): RedirectResponse
    {
        try {
            $data = $request->validated();
            $this->updateUseCase->execute($code, $data);

            return redirect()->back()->with('toast', [
                'type' => 'success',
                'message' => 'Cập nhật thành công!',
            ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.media-folder.list')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy thư mục hoặc thư mục đã bị xóa.',
            ]);
        }
    }

    public function confirmDelete(string $code)
    {
        try {
            $entity = $this->getDetailUseCase->execute($code);
            $viewModel = MediaFolderViewModel::fromEntity($entity);

            return view('pages.admin.media-folder.delete', [
                'item' => $viewModel,
            ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.media-folder.list')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy thư mục hoặc thư mục đã bị xóa.',
            ]);
        }
    }

    public function destroy(string $code): RedirectResponse
    {
        try {
            $this->deleteUseCase->execute($code);

            return redirect()->route('admin.media-folder.list')->with('toast', [
                'type' => 'success',
                'message' => 'Xóa thành công!',
            ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.media-folder.list')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy thư mục hoặc thư mục đã bị xóa.',
            ]);
        }
    }
}
