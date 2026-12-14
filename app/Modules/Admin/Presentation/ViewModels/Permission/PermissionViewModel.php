<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\Permission;

use App\Modules\Admin\Domain\Entities\Permission as PermissionEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class PermissionViewModel extends BaseViewModel
{
    public function __construct() {}

    public static function fromEntity(PermissionEntity $entity): self
    {
        return new self;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [];
    }
}
