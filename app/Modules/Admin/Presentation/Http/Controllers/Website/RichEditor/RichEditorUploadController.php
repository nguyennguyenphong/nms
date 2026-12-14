<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\RichEditor;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use App\Modules\Admin\Application\Services\RichEditor\RichEditorUploadService;
use App\Modules\Admin\Presentation\Http\Requests\RichEditor\RichEditorUploadRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Throwable;

class RichEditorUploadController extends Controller
{
    public function __construct(
        private readonly RichEditorUploadService $uploadService,
    ) {}

    public function __invoke(RichEditorUploadRequest $request): JsonResponse
    {
        try {
            $file = $request->file('file');
            $kind = (string) $request->input('kind', 'image');
            $context = $request->input('context');

            $result = $this->uploadService->store(
                file: $file,
                kind: $kind,
                context: is_string($context) ? $context : null,
            );

            return response()->json([
                'success' => true,
                'data' => $result,
            ], 201);
        } catch (Throwable $exception) {
            Log::error('RichEditor file upload failed', [
                'error' => $exception->getMessage(),
                'user_id' => $request->user('admin')?->getKey() ?? $request->user()?->getKey(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Tải tệp lên thất bại. Vui lòng thử lại.',
            ], 500);
        }
    }
}
