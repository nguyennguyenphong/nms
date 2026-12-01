<?php

namespace App\Modules\Admin\Presentation\ViewModels\Permission;

class PermissionViewModel
{
    public function __construct(

    ) {}

    public static function fromEntity($entity): self
    {
        return new self;
    }
}
