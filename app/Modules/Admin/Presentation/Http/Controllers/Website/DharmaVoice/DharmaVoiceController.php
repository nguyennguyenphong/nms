<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\DharmaVoice;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Application\Services\DharmaVoice\DharmaVoiceDataTableService;
use App\Modules\Admin\Application\Services\DharmaVoice\DharmaVoiceService;
use App\Modules\Admin\Application\UseCases\DharmaVoice\CreateDharmaVoiceUseCase;
use App\Modules\Admin\Application\UseCases\DharmaVoice\DeleteDharmaVoiceUseCase;
use App\Modules\Admin\Application\UseCases\DharmaVoice\GetAllDharmaVoiceUseCase;
use App\Modules\Admin\Application\UseCases\DharmaVoice\GetDharmaVoiceDetailUseCase;
use App\Modules\Admin\Application\UseCases\DharmaVoice\UpdateDharmaVoiceUseCase;
use App\Modules\Admin\Application\UseCases\DharmaVoiceCategory\GetAllDharmaVoiceCategoryUseCase;
use App\Modules\Admin\Application\UseCases\Monastic\GetAllMonasticUseCase;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\DharmaVoice\DharmaVoiceRequest;
use App\Modules\Admin\Presentation\ViewModels\DharmaVoice\DharmaVoiceViewModel;
use App\Modules\Admin\Presentation\ViewModels\DharmaVoiceCategory\DharmaVoiceCategoryViewModel;
use App\Support\MediaStorage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DharmaVoiceController extends Controller
{
    public function __construct(
        private readonly CreateDharmaVoiceUseCase $createUseCase,
        private readonly GetAllDharmaVoiceUseCase $getAllUseCase,
        private readonly GetDharmaVoiceDetailUseCase $getDetailUseCase,
        private readonly UpdateDharmaVoiceUseCase $updateUseCase,
        private readonly DeleteDharmaVoiceUseCase $deleteUseCase,
        private readonly GetAllDharmaVoiceCategoryUseCase $getAllCategoryUseCase,
        private readonly GetAllMonasticUseCase $getAllMonasticUseCase,
        private readonly DharmaVoiceDataTableService $dataTableService,
        private readonly DharmaVoiceService $service,
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json') {
            return response()->json($this->dataTableService->handle($request));
        }

        $filters = [
            'search' => $request->query('search'),
            'category_id' => $request->query('category_id'),
            'status' => $request->query('status'),
            'sort_by' => $request->query('sort_by', 'id'),
            'sort_dir' => $request->query('sort_dir', 'desc'),
            'per_page' => (int) $request->query('per_page', 10),
            'page' => (int) $request->query('page', 1),
        ];

        $paginator = $this->getAllUseCase->execute($filters);
        $paginator->through(fn ($entity) => DharmaVoiceViewModel::fromEntity($entity));

        $totalVoices = $this->service->getTotalVoices();
        $totalDeletedData = $this->service->getTotalDeletedData();
        $totalHiddenData = $this->service->getTotalHiddenData();
        $currentTime = current_datetime();

        $categories = $this->getAllCategoryUseCase->execute([], false);
        $categoriesViewModel = array_map(
            fn ($cat) => DharmaVoiceCategoryViewModel::fromEntity($cat),
            $categories
        );

        return view('pages.admin.dharma-voice.index', [
            'items' => $paginator,
            'voices' => $paginator,
            'dharmaVoices' => $paginator,
            'totalVoices' => $totalVoices,
            'totalDeletedData' => $totalDeletedData,
            'totalHiddenData' => $totalHiddenData,
            'currentTime' => $currentTime,
            'categories' => $categoriesViewModel,
        ]);
    }

    public function create(): View
    {
        $categories = $this->getAllCategoryUseCase->execute([], false, true);
        $categoriesViewModel = array_map(
            fn ($cat) => DharmaVoiceCategoryViewModel::fromEntity($cat),
            $categories
        );
        $monastics = $this->getMonasticSelectOptions();

        return view('pages.admin.dharma-voice.create', [
            'categories' => $categoriesViewModel,
            'monastics' => $monastics,
        ]);
    }

    public function detail(string $code): View|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($code);
            $viewModel = DharmaVoiceViewModel::fromEntity($entity);

            $categories = $this->getAllCategoryUseCase->execute([], false, true);
            $categoriesViewModel = array_map(
                fn ($cat) => DharmaVoiceCategoryViewModel::fromEntity($cat),
                $categories
            );
            $monastics = $this->getMonasticSelectOptions();

            return view('pages.admin.dharma-voice.show', [
                'item' => $viewModel,
                'voice' => $viewModel,
                'dharmaVoice' => $viewModel,
                'categories' => $categoriesViewModel,
                'monastics' => $monastics,
            ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.dharma-voice.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy bài pháp âm hoặc bài pháp âm đã bị xóa.',
                ]);
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.dharma-voice.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không thể tải thông tin bài pháp âm.',
                ]);
        }
    }

    public function show(string $code): View|RedirectResponse
    {
        return $this->detail($code);
    }

    public function store(DharmaVoiceRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('media_file')) {
            $path = $request->file('media_file')->store('dharma-voices/media', 'public');
            $data['media_url'] = 'storage/'.$path;
        }

        if ($request->hasFile('thumbnail')) {
            $path = MediaStorage::store($request->file('thumbnail'), 'dharma-voices');
            $data['thumbnail'] = 'storage/'.$path;
        } elseif (! isset($data['thumbnail']) || ! is_string($data['thumbnail']) || str_starts_with($data['thumbnail'], '{')) {
            unset($data['thumbnail']);
        }

        try {
            $entity = $this->createUseCase->execute($data);

            return redirect()
                ->route('admin.dharma-voice.detail', $entity->getCode())
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Tạo bài pháp âm thành công.',
                ]);
        } catch (BusinessException|\InvalidArgumentException $e) {
            return back()
                ->withInput()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => $e->getMessage(),
                ]);
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Đã xảy ra lỗi khi tạo bài pháp âm: '.$e->getMessage(),
                ]);
        }
    }

    public function update(DharmaVoiceRequest $request, string $code): RedirectResponse
    {
        $data = $request->validated();

        $existing = null;
        try {
            $existing = $this->getDetailUseCase->execute($code);
        } catch (\Throwable $e) {
            // Handled downstream by updateUseCase if not found
        }

        // Handle media_file upload or keep existing
        if ($request->hasFile('media_file')) {
            $uploadedMedia = $request->file('media_file');
            $existingMedia = $existing?->getMediaUrl();
            $isSameMedia = false;

            if (! empty($existingMedia) && str_starts_with($existingMedia, 'storage/')) {
                $cleanPath = ltrim(str_replace('storage/', '', $existingMedia), '/');
                $diskPath = Storage::disk('public')->path($cleanPath);
                if (file_exists($diskPath) && md5_file($uploadedMedia->getRealPath()) === md5_file($diskPath)) {
                    $isSameMedia = true;
                }
            }

            if ($isSameMedia) {
                $data['media_url'] = $existingMedia;
            } else {
                $path = $uploadedMedia->store('dharma-voices/media', 'public');
                $data['media_url'] = 'storage/'.$path;
            }
        } elseif (! empty($data['remove_media_file']) && ((int) $data['remove_media_file'] === 1 || $data['remove_media_file'] === true)) {
            $data['media_url'] = $data['media_url'] ?? '';
        } else {
            if (empty($data['media_url']) && $existing?->getMediaUrl()) {
                $data['media_url'] = $existing->getMediaUrl();
            }
        }

        // Handle thumbnail comparison: if same image, keep original; if different, save new
        if ($request->hasFile('thumbnail')) {
            $uploadedThumb = $request->file('thumbnail');
            $existingThumb = $existing?->getThumbnail();
            $isSameImage = false;

            if (! empty($existingThumb)) {
                $cleanPath = ltrim(str_replace('storage/', '', $existingThumb), '/');
                $diskPath = Storage::disk('public')->path($cleanPath);
                if (file_exists($diskPath) && md5_file($uploadedThumb->getRealPath()) === md5_file($diskPath)) {
                    $isSameImage = true;
                }
            }

            if ($isSameImage) {
                $data['thumbnail'] = $existingThumb;
            } else {
                $path = MediaStorage::store($uploadedThumb, 'dharma-voices');
                $data['thumbnail'] = 'storage/'.$path;
            }
        } elseif (! empty($data['remove_thumbnail']) && ((int) $data['remove_thumbnail'] === 1 || $data['remove_thumbnail'] === true)) {
            $data['thumbnail'] = null;
        } else {
            if ($existing?->getThumbnail()) {
                $data['thumbnail'] = $existing->getThumbnail();
            } else {
                unset($data['thumbnail']);
            }
        }

        try {
            $result = $this->updateUseCase->execute($code, $data);

            if (! $result->isDirty) {
                return redirect()
                    ->route('admin.dharma-voice.detail', $code)
                    ->with('toast', [
                        'type' => 'info',
                        'message' => 'Không có dữ liệu nào thay đổi.',
                    ]);
            }

            return redirect()
                ->route('admin.dharma-voice.detail', $code)
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Cập nhật bài pháp âm thành công.',
                ]);
        } catch (ConcurrencyException $e) {
            return back()
                ->withInput()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.',
                ]);
        } catch (BusinessException|\InvalidArgumentException $e) {
            return back()
                ->withInput()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => $e->getMessage(),
                ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.dharma-voice.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy bài pháp âm hoặc bài pháp âm đã bị xóa.',
                ]);
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Đã xảy ra lỗi khi cập nhật bài pháp âm: '.$e->getMessage(),
                ]);
        }
    }

    public function confirmDelete(string $code): View|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($code);
            $viewModel = DharmaVoiceViewModel::fromEntity($entity);

            return view('pages.admin.dharma-voice.delete', [
                'item' => $viewModel,
                'voice' => $viewModel,
                'dharmaVoice' => $viewModel,
            ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.dharma-voice.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy bài pháp âm.',
                ]);
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.dharma-voice.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không thể tải thông tin xóa bài pháp âm.',
                ]);
        }
    }

    public function destroy(string $code): RedirectResponse
    {
        try {
            $this->deleteUseCase->execute($code);

            return redirect()
                ->route('admin.dharma-voice.index')
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Xóa bài pháp âm thành công.',
                ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.dharma-voice.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy bài pháp âm hoặc đã bị xóa.',
                ]);
        } catch (\Throwable $e) {
            return back()->with('toast', [
                'type' => 'danger',
                'message' => 'Đã xảy ra lỗi khi xóa bài pháp âm: '.$e->getMessage(),
            ]);
        }
    }

    private function getMonasticSelectOptions(): array
    {
        $monastics = $this->getAllMonasticUseCase->execute();
        $options = [];
        foreach ($monastics as $m) {
            $options[] = [
                'label' => $m->getBuddhistName() ?? $m->getName(),
                'value' => $m->getId(),
            ];
        }

        return $options;
    }
}
