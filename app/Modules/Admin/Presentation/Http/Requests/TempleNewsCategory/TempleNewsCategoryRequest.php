<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleNewsCategory;

use App\Modules\Admin\Presentation\Http\Requests\Concerns\AbstractCategoryRequest;

class TempleNewsCategoryRequest extends AbstractCategoryRequest
{
    protected function nameField(): string
    {
        return 'news_category_name';
    }

    protected function tableName(): string
    {
        return 'temple_news_categories';
    }
}
