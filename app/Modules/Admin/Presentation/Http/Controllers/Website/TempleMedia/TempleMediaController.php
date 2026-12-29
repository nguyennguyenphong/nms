<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleMedia;

use App\Models\TempleMedia;
use App\Modules\Admin\Application\Services\MediaFolder\MediaFolderService;
use App\Modules\Admin\Application\UseCases\MediaFolder\CreateMediaFolderUseCase;
use App\Modules\Admin\Application\UseCases\ModelHasMedia\CreateModelHasMediaUseCase;
use App\Modules\Admin\Application\UseCases\TempleMedia\CreateTempleMediaUseCase;
use App\Modules\Admin\Application\UseCases\TempleMedia\DeleteTempleMediaUseCase;
use App\Modules\Admin\Application\UseCases\TempleMedia\GetAllTempleMediaUseCase;
use App\Modules\Admin\Application\UseCases\TempleMedia\GetTempleMediaDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleMedia\UpdateTempleMediaUseCase;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\TempleMedia\TempleMediaRequest;
use App\Modules\Admin\Presentation\ViewModels\MediaFolder\MediaFolderViewModel;
use App\Modules\Admin\Presentation\ViewModels\TempleMedia\TempleMediaViewModel;
use App\Modules\Common\Infrastructure\Support\MediaStorage;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Throwable;

class TempleMediaController extends Controller
{
    public function __construct(
        protected readonly CreateTempleMediaUseCase $createUseCase,
        protected readonly GetAllTempleMediaUseCase $getAllUseCase,
        protected readonly GetTempleMediaDetailUseCase $getDetailUseCase,
        protected readonly UpdateTempleMediaUseCase $updateUseCase,
        protected readonly DeleteTempleMediaUseCase $deleteUseCase,
        protected readonly CreateMediaFolderUseCase $createFolderUseCase,
        protected readonly MediaFolderService $folderService,
        protected readonly CreateModelHasMediaUseCase $createPivotUseCase,
    ) {}

    public function index(Request $request): View
    {
        $filters = [
            'search' => $request->query('search'),
            'folder_id' => $request->query('folder_id'),
            'sort_by' => $request->query('sort_by', 'id'),
            'sort_dir' => $request->query('sort_dir', 'desc'),
            'per_page' => $request->query('per_page', 10),
        ];

        $paginator = $this->getAllUseCase->execute($filters);
        $paginator->through(fn ($entity) => TempleMediaViewModel::fromEntity($entity));

        $totalMedia = TempleMedia::count();
        $totalDeletedData = TempleMedia::onlyTrashed()->count();
        $currentTime = now()->format('H:i d-m-Y');

        $folders = $this->folderService->getAll();
        $foldersViewModels = array_map(fn ($entity) => MediaFolderViewModel::fromEntity($entity), $folders);

        return view('pages.admin.temple-media.index', [
            'items' => $paginator,
            'totalMedia' => $totalMedia,
            'totalDeletedData' => $totalDeletedData,
            'currentTime' => $currentTime,
            'folders' => $foldersViewModels,
        ]);
    }

    public function create(): View
    {
        $folders = $this->folderService->getAll();
        $foldersViewModels = array_map(fn ($entity) => MediaFolderViewModel::fromEntity($entity), $folders);

        return view('pages.admin.temple-media.create', [
            'folders' => $foldersViewModels,
        ]);
    }

    public function store(TempleMediaRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $uploadService = app(\App\Modules\Admin\Application\Services\RichEditor\RichEditorUploadService::class);
        if ($request->hasFile('thumbnail_url')) {
            $stored = $uploadService->store(
                $request->file('thumbnail_url'),
                'image',
                'temple-media',
                \App\Modules\Common\Infrastructure\Support\Media\ImageUploadProcessor::PRESET_THUMBNAIL,
            );
            $data['thumbnail_url'] = $stored['path'];
        }
        if ($request->hasFile('file_name')) {
            $file = $request->file('file_name');
            $mime = (string) $file->getMimeType();
            $kind = match (true) {
                str_starts_with($mime, 'image/') => 'image',
                str_starts_with($mime, 'video/') => 'video',
                str_starts_with($mime, 'audio/') => 'audio',
                default => 'document',
            };
            $stored = $uploadService->store(
                $file,
                $kind,
                'temple-media',
                $kind === 'image' ? \App\Modules\Common\Infrastructure\Support\Media\ImageUploadProcessor::PRESET_ARTICLE : null,
            );
            $data['file_name'] = $stored['path'];
        }
        $this->createUseCase->execute($data);

        return redirect()->route('admin.temple-media.index')->with('toast', [
            'type' => 'success',
            'message' => 'Tạo thành công!',
        ]);
    }

    public function show(int $id): View|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($id);
            $viewModel = TempleMediaViewModel::fromEntity($entity);

            $folders = $this->folderService->getAll();
            $foldersViewModels = array_map(fn ($entity) => MediaFolderViewModel::fromEntity($entity), $folders);

            return view('pages.admin.temple-media.show', [
                'item' => $viewModel,
                'folders' => $foldersViewModels,
            ]);
        } catch (NotFoundException $exception) {
            return redirect()->route('admin.temple-media.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy tập tin hoặc tập tin đã bị xóa.',
            ]);
        }
    }

    public function update(TempleMediaRequest $request, int $id): RedirectResponse
    {
        try {
            $data = $request->validated();
            $uploadService = app(\App\Modules\Admin\Application\Services\RichEditor\RichEditorUploadService::class);
            if ($request->hasFile('thumbnail_url')) {
                $stored = $uploadService->store(
                    $request->file('thumbnail_url'),
                    'image',
                    'temple-media',
                    \App\Modules\Common\Infrastructure\Support\Media\ImageUploadProcessor::PRESET_THUMBNAIL,
                );
                $data['thumbnail_url'] = $stored['path'];
            }
            if ($request->hasFile('file_name')) {
                $file = $request->file('file_name');
                $mime = (string) $file->getMimeType();
                $kind = match (true) {
                    str_starts_with($mime, 'image/') => 'image',
                    str_starts_with($mime, 'video/') => 'video',
                    str_starts_with($mime, 'audio/') => 'audio',
                    default => 'document',
                };
                $stored = $uploadService->store(
                    $file,
                    $kind,
                    'temple-media',
                    $kind === 'image' ? \App\Modules\Common\Infrastructure\Support\Media\ImageUploadProcessor::PRESET_ARTICLE : null,
                );
                $data['file_name'] = $stored['path'];
            }
            $this->updateUseCase->execute($id, $data);

            return redirect()->back()->with('toast', [
                'type' => 'success',
                'message' => 'Cập nhật thành công!',
            ]);
        } catch (NotFoundException $exception) {
            return redirect()->route('admin.temple-media.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy tập tin hoặc tập tin đã bị xóa.',
            ]);
        }
    }

    public function confirmDelete(int $id): View|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($id);
            $viewModel = TempleMediaViewModel::fromEntity($entity);

            return view('pages.admin.temple-media.delete', [
                'item' => $viewModel,
            ]);
        } catch (NotFoundException $exception) {
            return redirect()->route('admin.temple-media.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy tập tin hoặc tập tin đã bị xóa.',
            ]);
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->deleteUseCase->execute($id);

            return redirect()->route('admin.temple-media.index')->with('toast', [
                'type' => 'success',
                'message' => 'Xóa thành công!',
            ]);
        } catch (NotFoundException $exception) {
            return redirect()->route('admin.temple-media.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy tập tin hoặc tập tin đã bị xóa.',
            ]);
        }
    }

    public function uploadEditor(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'upload' => [
                'required',
                'file',
                'image',
                'mimes:jpeg,jpg,png,gif,webp',
                'max:10240',
            ],
        ], [
            'upload.required' => 'Vui lòng chọn tệp tin tải lên.',
            'upload.file' => 'Dữ liệu tải lên phải là một tệp tin hợp lệ.',
            'upload.image' => 'Tệp tin phải là định dạng hình ảnh.',
            'upload.mimes' => 'Chỉ chấp nhận các định dạng ảnh: jpeg, jpg, png, gif, webp.',
            'upload.max' => 'Dung lượng ảnh tối đa không được vượt quá 10MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'uploaded' => 0,
                'error' => ['message' => $validator->errors()->first('upload')],
            ], 422);
        }

        $file = $request->file('upload');

        try {
            $processed = app(\App\Modules\Common\Infrastructure\Support\Media\ImageUploadProcessor::class)->processAndStore(
                file: $file,
                preset: \App\Modules\Common\Infrastructure\Support\Media\ImageUploadProcessor::PRESET_ARTICLE,
                diskName: 'public',
            );
            $extension = $processed['extension'];
            $mime = $processed['mime_type'];
            $width = $processed['width'];
            $height = $processed['height'];
            $size = $processed['size'];
            $storagePath = $processed['path'];
            $fileName = $processed['file_name'];

            $originalName = $file->getClientOriginalName();
            $originalNameWithoutExtension = pathinfo($originalName, PATHINFO_FILENAME);

            $url = asset('storage/'.$storagePath);

            $folderEntity = $this->folderService->findBySlug('ckeditor');
            if ($folderEntity === null) {
                $folderEntity = $this->createFolderUseCase->execute([
                    'name' => 'CKEditor',
                    'slug' => 'ckeditor',
                    'path' => '/ckeditor/',
                    'description' => 'Thư mục chứa tệp tin tải lên từ trình soạn thảo CKEditor.',
                ]);
            }
            $folderId = $folderEntity->getId();

            $mediaData = [
                'folder_id' => $folderId,
                'disk' => 'public',
                'path' => $storagePath,
                'url' => $url,
                'thumbnail_url' => $url,
                'file_name' => $fileName,
                'original_name' => $originalName,
                'mime_type' => $mime,
                'extension' => $extension,
                'size' => $size,
                'width' => $width,
                'height' => $height,
                'duration' => null,
                'alt_text' => $originalNameWithoutExtension,
                'title' => $originalNameWithoutExtension,
                'caption' => null,
                'conversions' => $processed['conversions'],
                'is_public' => true,
                'is_optimized' => true,
            ];

            $entity = $this->createUseCase->execute($mediaData);

            $modelType = $request->input('model_type') ?: $request->input('model_name');
            $modelId = (int) $request->input('model_id');
            if ($modelType && $modelId > 0) {
                $this->createPivotUseCase->execute([
                    'media_id' => $entity->getId(),
                    'model_type' => $modelType,
                    'model_id' => $modelId,
                    'collection_name' => 'editor',
                    'name' => $originalNameWithoutExtension,
                    'order_column' => 0,
                ]);
            }

            return response()->json([
                'uploaded' => 1,
                'fileName' => $fileName,
                'url' => $url,
            ]);
        } catch (Throwable $exception) {
            return response()->json([
                'uploaded' => 0,
                'error' => ['message' => 'Lỗi khi xử lý hình ảnh: '.$exception->getMessage()],
            ], 500);
        }
    }
}
