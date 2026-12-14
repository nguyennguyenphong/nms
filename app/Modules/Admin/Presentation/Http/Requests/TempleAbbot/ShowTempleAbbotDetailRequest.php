<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleAbbot;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class ShowTempleAbbotDetailRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
        ];
    }
}
