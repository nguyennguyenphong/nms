<?php

namespace App\Modules\Admin\Presentation\Http\Requests\TempleAbbot;

use Illuminate\Foundation\Http\FormRequest;

class ShowTempleAbbotDetailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string'],
        ];
    }
}
