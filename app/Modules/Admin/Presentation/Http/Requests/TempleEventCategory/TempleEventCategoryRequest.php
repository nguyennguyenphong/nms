<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleEventCategory;

use App\Modules\Admin\Presentation\Http\Requests\Concerns\AbstractCategoryRequest;

class TempleEventCategoryRequest extends AbstractCategoryRequest
{
    protected function nameField(): string
    {
        return 'event_category_name';
    }

    protected function tableName(): string
    {
        return 'temple_event_categories';
    }
}
