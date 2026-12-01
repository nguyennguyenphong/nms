<?php

namespace App\Modules\Admin\Presentation\ViewModels\TempleGallery;

use App\Modules\Admin\Domain\Entities\TempleGallery as TempleGalleryEntity;

class TempleGalleryDetailViewModel
{
    public function __construct(
        public readonly TempleGalleryViewModel $gallery,
        public readonly array $categories = [],
        public readonly array $historyLogs = []
    ) {}

    public static function fromEntity(
        TempleGalleryEntity $entity,
        array $categories = [],
        array $historyLogs = []
    ): self {
        return new self(
            gallery: TempleGalleryViewModel::fromEntity($entity),
            categories: $categories,
            historyLogs: $historyLogs
        );
    }
}
