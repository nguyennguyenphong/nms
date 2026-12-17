<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Buddhist;

use App\Models\Buddhist as BuddhistModel;
use App\Modules\Admin\Application\Services\Media\AbstractContentMediaHelper;
use App\Modules\Admin\Domain\Exceptions\RefugeCardPdfException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class BuddhistMediaHelper extends AbstractContentMediaHelper
{
    /**
     * @var array{slug: string, name: string, path: string, description: string}
     */
    private const MEDIA_FOLDER_CONFIG = [
        'slug' => 'phat-tu',
        'name' => 'Phật tử',
        'path' => 'buddhists',
        'description' => 'Thư mục chứa hồ sơ và thẻ quy y của Phật tử',
    ];

    protected function modelClass(): string
    {
        return BuddhistModel::class;
    }

    protected function uploadContext(): string
    {
        return 'buddhists';
    }

    /**
     * @return array{slug: string, name: string, path: string, description: string}
     */
    protected function folderConfig(): array
    {
        return self::MEDIA_FOLDER_CONFIG;
    }

    public function storeRefugeCardPdf(
        string $pdfBinary,
        int $buddhistId,
        ?string $existingPath,
        ?int $actorId,
        string $fullName,
    ): string {
        $tmpPath = tempnam(sys_get_temp_dir(), 'refuge-card-');
        if ($tmpPath === false) {
            throw RefugeCardPdfException::unableToAllocateTempFile();
        }

        try {
            file_put_contents($tmpPath, $pdfBinary);

            $slugName = Str::slug($fullName) ?: 'phat-tu';
            $uploadedFile = new UploadedFile(
                $tmpPath,
                sprintf('the-quy-y-%d-%s.pdf', $buddhistId, $slugName),
                'application/pdf',
                null,
                true,
            );

            $stored = $this->uploadService->store($uploadedFile, 'document', $this->uploadContext());
            $newStoragePath = self::STORAGE_PREFIX.$stored['path'];

            if ($existingPath && str_starts_with(ltrim($existingPath, '/'), self::STORAGE_PREFIX)) {
                $this->deletePublicStorageFile($existingPath);
            }

            $this->mediaSyncService->dispatchSync(
                modelType: $this->modelClass(),
                modelId: $buddhistId,
                collections: [
                    'refuge_card' => [$newStoragePath],
                ],
                folderConfig: $this->folderConfig(),
                actorId: $actorId,
                labelPrefix: $fullName,
            );

            return $newStoragePath;
        } finally {
            if (is_file($tmpPath)) {
                @unlink($tmpPath);
            }
        }
    }
}
