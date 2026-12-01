<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleMedia;

use App\Http\Controllers\Controller;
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
use App\Support\MediaStorage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Throwable;

class TempleMediaController extends Controller
{
    protected CreateTempleMediaUseCase $createUseCase;

    protected GetAllTempleMediaUseCase $getAllUseCase;

    protected GetTempleMediaDetailUseCase $getDetailUseCase;

    protected UpdateTempleMediaUseCase $updateUseCase;

    protected DeleteTempleMediaUseCase $deleteUseCase;

    protected CreateMediaFolderUseCase $createFolderUseCase;

    protected MediaFolderService $folderService;

    protected CreateModelHasMediaUseCase $createPivotUseCase;

    public function __construct(
        CreateTempleMediaUseCase $createUseCase,
        GetAllTempleMediaUseCase $getAllUseCase,
        GetTempleMediaDetailUseCase $getDetailUseCase,
        UpdateTempleMediaUseCase $updateUseCase,
        DeleteTempleMediaUseCase $deleteUseCase,
        CreateMediaFolderUseCase $createFolderUseCase,
        MediaFolderService $folderService,
        CreateModelHasMediaUseCase $createPivotUseCase
    ) {
        $this->createUseCase = $createUseCase;
        $this->getAllUseCase = $getAllUseCase;
        $this->getDetailUseCase = $getDetailUseCase;
        $this->updateUseCase = $updateUseCase;
        $this->deleteUseCase = $deleteUseCase;
        $this->createFolderUseCase = $createFolderUseCase;
        $this->folderService = $folderService;
        $this->createPivotUseCase = $createPivotUseCase;
    }

    public function index(Request $request)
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
        $foldersViewModels = array_map(fn ($e) => MediaFolderViewModel::fromEntity($e), $folders);

        return view('pages.admin.temple-media.index', [
            'items' => $paginator,
            'totalMedia' => $totalMedia,
            'totalDeletedData' => $totalDeletedData,
            'currentTime' => $currentTime,
            'folders' => $foldersViewModels,
        ]);
    }

    public function create()
    {
        $folders = $this->folderService->getAll();
        $foldersViewModels = array_map(fn ($e) => MediaFolderViewModel::fromEntity($e), $folders);

        return view('pages.admin.temple-media.create', [
            'folders' => $foldersViewModels,
        ]);
    }

    public function store(TempleMediaRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if ($request->hasFile('thumbnail_url')) {
            $data['thumbnail_url'] = MediaStorage::store($request->file('thumbnail_url'), 'uploads');
        }
        if ($request->hasFile('file_name')) {
            $file = $request->file('file_name');
            $data['file_name'] = str_starts_with((string) $file->getMimeType(), 'image/')
                ? MediaStorage::store($file, 'uploads')
                : $file->store('uploads', 'public');
        }
        $this->createUseCase->execute($data);

        return redirect()->route('admin.temple-media.list')->with('toast', [
            'type' => 'success',
            'message' => 'Tạo thành công!',
        ]);
    }

    public function show(string $code)
    {
        try {
            $entity = $this->getDetailUseCase->execute($code);
            $viewModel = TempleMediaViewModel::fromEntity($entity);

            $folders = $this->folderService->getAll();
            $foldersViewModels = array_map(fn ($e) => MediaFolderViewModel::fromEntity($e), $folders);

            return view('pages.admin.temple-media.show', [
                'item' => $viewModel,
                'folders' => $foldersViewModels,
            ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.temple-media.list')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy tập tin hoặc tập tin đã bị xóa.',
            ]);
        }
    }

    public function update(TempleMediaRequest $request, string $code): RedirectResponse
    {
        try {
            $data = $request->validated();
            if ($request->hasFile('thumbnail_url')) {
                $data['thumbnail_url'] = MediaStorage::store($request->file('thumbnail_url'), 'uploads');
            }
            if ($request->hasFile('file_name')) {
                $file = $request->file('file_name');
                $data['file_name'] = str_starts_with((string) $file->getMimeType(), 'image/')
                    ? MediaStorage::store($file, 'uploads')
                    : $file->store('uploads', 'public');
            }
            $this->updateUseCase->execute($code, $data);

            return redirect()->back()->with('toast', [
                'type' => 'success',
                'message' => 'Cập nhật thành công!',
            ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.temple-media.list')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy tập tin hoặc tập tin đã bị xóa.',
            ]);
        }
    }

    public function confirmDelete(string $code)
    {
        try {
            $entity = $this->getDetailUseCase->execute($code);
            $viewModel = TempleMediaViewModel::fromEntity($entity);

            return view('pages.admin.temple-media.delete', [
                'item' => $viewModel,
            ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.temple-media.list')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy tập tin hoặc tập tin đã bị xóa.',
            ]);
        }
    }

    public function destroy(string $code): RedirectResponse
    {
        try {
            $this->deleteUseCase->execute($code);

            return redirect()->route('admin.temple-media.list')->with('toast', [
                'type' => 'success',
                'message' => 'Xóa thành công!',
            ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.temple-media.list')->with('toast', [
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
            $imageManager = new ImageManager(new Driver);
            $image = $imageManager->read($file->getRealPath());

            $image->scaleDown(1920, 1080);

            $extension = strtolower($file->guessExtension() ?: 'jpg');
            if ($extension === 'png') {
                $encoded = $image->toPng();
                $mime = 'image/png';
            } elseif ($extension === 'gif') {
                $encoded = $image->toGif();
                $mime = 'image/gif';
            } elseif ($extension === 'webp') {
                $encoded = $image->toWebp(82);
                $mime = 'image/webp';
            } else {
                $encoded = $image->toJpeg(85);
                $mime = 'image/jpeg';
                $extension = 'jpg';
            }

            $width = $image->width();
            $height = $image->height();
            $size = strlen((string) $encoded);

            $originalName = $file->getClientOriginalName();
            $originalNameWithoutExtension = pathinfo($originalName, PATHINFO_FILENAME);
            $requestedModel = $request->input('model_name') ?: $request->input('model_type');
            if (empty($requestedModel)) {
                $referer = (string) $request->header('referer');
                if (str_contains($referer, 'temple-event')) {
                    $requestedModel = 'App\Models\TempleEvent';
                } elseif (str_contains($referer, 'retreat')) {
                    $requestedModel = 'App\Models\TempleRetreat';
                } elseif (str_contains($referer, 'dharma-voice')) {
                    $requestedModel = 'App\Models\DharmaVoice';
                } elseif (str_contains($referer, 'charity-activity')) {
                    $requestedModel = 'App\Models\CharityActivity';
                } elseif (str_contains($referer, 'temple-news')) {
                    $requestedModel = 'App\Models\TempleNews';
                } elseif (str_contains($referer, 'temple-gallery')) {
                    $requestedModel = 'App\Models\TempleGallery';
                }
            }

            $tableName = null;
            if (! empty($requestedModel)) {
                $normalizedWithSlash = '/'.ltrim(str_replace('\\', '/', $requestedModel), '/');
                $normalizedWithBackslash = '\\'.ltrim(str_replace('/', '\\', $requestedModel), '\\');
                $normalizedPlain = ltrim(str_replace('/', '\\', $requestedModel), '\\');
                $shortName = class_basename($requestedModel);

                $modelRow = DB::table('models')
                    ->where('is_active', 1)
                    ->whereNull('deleted_at')
                    ->where(function ($query) use ($requestedModel, $normalizedWithSlash, $normalizedWithBackslash, $normalizedPlain, $shortName) {
                        $query->where('model_name', $requestedModel)
                            ->orWhere('model_name', $normalizedWithSlash)
                            ->orWhere('model_name', $normalizedWithBackslash)
                            ->orWhere('model_name', $normalizedPlain)
                            ->orWhere('model_name', 'like', "%/{$shortName}")
                            ->orWhere('model_name', 'like', "%\\{$shortName}")
                            ->orWhere('table_name', $requestedModel)
                            ->orWhere('code', $requestedModel);
                    })
                    ->first();

                if ($modelRow && ! empty($modelRow->table_name)) {
                    $tableName = $modelRow->table_name;
                } elseif (str_contains($requestedModel, 'TempleNews')) {
                    $tableName = 'temple_news';
                } elseif (str_contains($requestedModel, 'TempleGalleryCategory')) {
                    $tableName = 'temple_gallery_categories';
                } elseif (str_contains($requestedModel, 'TempleGallery')) {
                    $tableName = 'temple_galleries';
                } elseif (str_contains($requestedModel, 'TempleInfo')) {
                    $tableName = 'temple_info';
                }
            }

            $folderName = match ($tableName) {
                'temple_news' => 'temple-news',
                'temple_galleries' => 'temple-gallery',
                'temple_gallery_categories' => 'temple-gallery-category',
                default => $tableName,
            };

            $targetDir = $folderName ?: 'uploads/editor';
            $storagePath = MediaStorage::put((string) $encoded, $targetDir, $extension);
            $fileName = basename($storagePath);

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
                'conversions' => null,
                'is_public' => 1,
                'is_optimized' => 1,
            ];

            $entity = $this->createUseCase->execute($mediaData);

            $modelType = $request->input('model_type') ?: ($requestedModel ?: null);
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
        } catch (Throwable $e) {
            return response()->json([
                'uploaded' => 0,
                'error' => ['message' => 'Lỗi khi xử lý hình ảnh: '.$e->getMessage()],
            ], 500);
        }
    }
}
