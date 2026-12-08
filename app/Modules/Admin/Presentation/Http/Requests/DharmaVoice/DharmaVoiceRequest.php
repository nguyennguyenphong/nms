<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\DharmaVoice;

use App\Modules\Admin\Domain\Enums\DharmaVoiceMediaType;
use App\Modules\Admin\Domain\Enums\PublicationStatus;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DharmaVoiceRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('slug')) {
            $slug = trim((string) $this->input('slug'));
            $this->merge([
                'slug' => $slug !== '' ? Str::slug($slug) : null,
            ]);
        }

        foreach (['has_account', 'is_featured', 'remove_media_file', 'remove_thumbnail'] as $field) {
            if ($this->exists($field)) {
                $this->merge([$field => $this->normalizeBooleanInput($this->input($field))]);
            }
        }
    }

    public function rules(): array
    {
        return $this->isUpdateRequest()
            ? $this->updateRules()
            : $this->storeRules();
    }

    public function messages(): array
    {
        return [
            'category_id.required' => trans('admin.validation.required'),
            'category_id.exists' => trans('admin.validation.exists'),
            'monastic_id.exists' => trans('admin.validation.exists'),
            'title.required' => trans('admin.validation.required'),
            'title.string' => trans('admin.validation.string'),
            'title.min' => trans('admin.validation.min5', ['min' => 3]),
            'title.max' => trans('admin.validation.max255', ['max' => 500]),
            'slug.string' => trans('admin.validation.string'),
            'slug.max' => trans('admin.validation.max255', ['max' => 255]),
            'slug.unique' => trans('admin.validation.unique'),
            'type.required' => trans('admin.validation.required'),
            'media_url.string' => trans('admin.validation.string'),
            'media_file.file' => trans('admin.validation.required'),
            'media_file.mimes' => trans('admin.validation.mimes', ['mimes' => 'mp3, wav, ogg, m4a, mp4, webm, aac, pdf']),
            'status.required' => trans('admin.validation.required'),
            'thumbnail.image' => trans('admin.validation.image'),
            'thumbnail.mimes' => trans('admin.validation.mimes', ['mimes' => 'jpeg, jpg, png, webp, gif']),
            'thumbnail.max' => trans('admin.validation.max5120', ['max' => 5120]),
            'version.required' => trans('admin.validation.required'),
            'version.integer' => trans('admin.validation.integer'),
            'version.min' => trans('admin.validation.min1', ['min' => 1]),
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        $message = $validator->errors()->first() ?: trans('admin.messages.error');

        throw new HttpResponseException(
            redirect()->back()
                ->withInput()
                ->withErrors($validator)
                ->with([
                    'type' => 'error',
                    'message' => $message,
                ])
        );
    }

    private function storeRules(): array
    {
        return [
            'category_id' => [
                'required',
                'integer',
                Rule::exists('temple_dharma_voice_categories', 'id')->whereNull('deleted_at'),
            ],
            'has_account' => 'nullable|boolean',
            'monastic_id' => 'nullable|integer|exists:monastics,id',
            'monastic_name' => 'nullable|string|max:255',
            'title' => 'required|string|min:3|max:500',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('temple_dharma_voices', 'slug')->whereNull('deleted_at'),
            ],
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'type' => ['required', Rule::enum(DharmaVoiceMediaType::class)],
            'media_source' => 'nullable|string|in:url,upload',
            'media_url' => 'nullable|string|max:500',
            'media_file' => 'nullable|file|mimes:mp3,wav,ogg,m4a,mp4,webm,aac,pdf|max:102400',
            'duration' => 'nullable|integer|min:0',
            'is_featured' => 'nullable|boolean',
            'status' => ['required', Rule::enum(PublicationStatus::class)],
            'thumbnail' => $this->hasFile('thumbnail') ? 'file|image|mimes:jpeg,jpg,png,webp,gif|max:5120' : 'nullable',
        ];
    }

    private function updateRules(): array
    {
        $id = $this->route('id');

        return [
            'category_id' => [
                'required',
                'integer',
                Rule::exists('temple_dharma_voice_categories', 'id')->whereNull('deleted_at'),
            ],
            'has_account' => 'nullable|boolean',
            'monastic_id' => 'nullable|integer|exists:monastics,id',
            'monastic_name' => 'nullable|string|max:255',
            'title' => 'required|string|min:3|max:500',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('temple_dharma_voices', 'slug')
                    ->ignore($id)
                    ->whereNull('deleted_at'),
            ],
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'type' => ['required', Rule::enum(DharmaVoiceMediaType::class)],
            'media_source' => 'nullable|string|in:url,upload',
            'media_url' => 'nullable|string|max:500',
            'media_file' => 'nullable|file|mimes:mp3,wav,ogg,m4a,mp4,webm,aac,pdf|max:102400',
            'remove_media_file' => 'nullable|boolean',
            'duration' => 'nullable|integer|min:0',
            'is_featured' => 'nullable|boolean',
            'status' => ['required', Rule::enum(PublicationStatus::class)],
            'thumbnail' => $this->hasFile('thumbnail') ? 'file|image|mimes:jpeg,jpg,png,webp,gif|max:5120' : 'nullable',
            'remove_thumbnail' => 'nullable|boolean',
            'version' => 'required|integer|min:1',
        ];
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
