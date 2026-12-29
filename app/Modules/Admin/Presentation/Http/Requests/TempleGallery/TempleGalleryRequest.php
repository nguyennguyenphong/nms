<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleGallery;

use App\Models\TempleGalleryItem;
use App\Modules\Admin\Domain\Enums\PublicationStatus;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use App\Modules\Common\Infrastructure\Support\HtmlContentSanitizer;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TempleGalleryRequest extends BaseFormRequest
{
    private const IMAGE_MIMES = 'jpeg,jpg,png,webp,gif';

    private const VIDEO_MIMES = 'mp4,mov,webm,m4v,avi';

    private const MAX_COVER_KB = 5120;

    private const MAX_PHOTO_KB = 10240;

    private const MAX_VIDEO_KB = 102400;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('title') && is_string($this->input('title'))) {
            $this->merge([
                'title' => trim($this->input('title')),
            ]);
        }

        if ($this->has('slug')) {
            $slug = trim((string) $this->input('slug'));
            $this->merge([
                'slug' => $slug !== '' ? Str::slug($slug) : null,
            ]);
        }

        if ($this->has('content') && is_string($this->input('content'))) {
            $this->merge([
                'content' => app(HtmlContentSanitizer::class)->sanitize($this->input('content'), 'full'),
            ]);
        }

        $this->normalizeBooleanInputs(['is_featured', 'remove_thumbnail', 'remove_banner']);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = [
            'gallery_category_id' => [
                'required',
                'integer',
                Rule::exists('temple_gallery_categories', 'id')->whereNull('deleted_at'),
            ],
            'title' => 'required|string|min:5|max:255',
            'slug' => 'nullable|string|max:255',
            'description' => 'required|string|max:2000',
            'content' => 'nullable|string',
            'thumbnail' => $this->hasFile('thumbnail')
                ? 'file|image|mimes:'.self::IMAGE_MIMES.'|max:'.self::MAX_COVER_KB
                : 'nullable|string',
            'banner' => $this->hasFile('banner')
                ? 'file|image|mimes:'.self::IMAGE_MIMES.'|max:'.self::MAX_COVER_KB
                : 'nullable|string',
            'event_date' => 'nullable|date',
            'location' => 'nullable|string|max:255',
            'photographer' => 'nullable|string|max:100',
            'status' => ['required', Rule::enum(PublicationStatus::class)],
            'is_featured' => 'nullable|boolean',
            'display_order' => 'nullable|integer|min:1|max:9998',
            'photos' => $this->isUpdateRequest()
                ? 'nullable|array|max:'.(int) config('media.image.max_files', 15)
                : 'required|array|min:1|max:'.(int) config('media.image.max_files', 15),
            'photos.*' => 'file|image|mimes:'.self::IMAGE_MIMES.'|max:'.self::MAX_PHOTO_KB,
            'videos' => 'nullable|array|max:'.(int) config('media.video.max_files', 1),
            'videos.*' => 'file|mimes:'.self::VIDEO_MIMES.'|max:'.self::MAX_VIDEO_KB,
        ];

        if ($this->isUpdateRequest()) {
            $rules['version'] = 'required|integer|min:1';
            $rules['remove_thumbnail'] = 'nullable|boolean';
            $rules['remove_banner'] = 'nullable|boolean';
            $rules['removed_item_ids'] = 'nullable|array';
            $rules['removed_item_ids.*'] = 'integer|exists:temple_gallery_items,id';
        }

        return $rules;
    }

    public function withValidator(Validator $validator): void
    {
        if (! $this->isUpdateRequest()) {
            return;
        }

        $validator->after(function (Validator $validator): void {
            $galleryId = (int) $this->route('id');
            if ($galleryId <= 0) {
                return;
            }

            $removedIds = array_map('intval', (array) $this->input('removed_item_ids', []));
            $remainingPhotosCount = TempleGalleryItem::query()
                ->where('gallery_id', $galleryId)
                ->where('media_type', 'image')
                ->when($removedIds !== [], fn ($q) => $q->whereNotIn('id', $removedIds))
                ->count();

            $newPhotosCount = is_array($this->file('photos')) ? count($this->file('photos')) : 0;

            if (($remainingPhotosCount + $newPhotosCount) < 1) {
                $validator->errors()->add('photos', trans('admin.validation.required'));
            }
        });
    }

    /**
     * Custom Vietnamese validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'gallery_category_id.required' => trans('admin.validation.required'),
            'gallery_category_id.integer' => trans('admin.validation.integer'),
            'gallery_category_id.exists' => trans('admin.validation.exists'),
            'title.required' => trans('admin.validation.required'),
            'title.string' => trans('admin.validation.string'),
            'title.min' => trans('admin.validation.min5', ['min' => 5]),
            'title.max' => trans('admin.validation.max255', ['max' => 255]),
            'slug.string' => trans('admin.validation.string'),
            'slug.max' => trans('admin.validation.max255', ['max' => 255]),
            'description.required' => trans('admin.validation.required'),
            'description.string' => trans('admin.validation.string'),
            'description.max' => trans('admin.validation.max2000', ['max' => 2000]),
            'thumbnail.image' => trans('admin.validation.image'),
            'thumbnail.mimes' => trans('admin.validation.mimes', ['mimes' => 'jpeg, jpg, png, webp, gif']),
            'thumbnail.max' => trans('admin.validation.maxFileSize', ['max' => '5MB']),
            'banner.image' => trans('admin.validation.image'),
            'banner.mimes' => trans('admin.validation.mimes', ['mimes' => 'jpeg, jpg, png, webp, gif']),
            'banner.max' => trans('admin.validation.maxFileSize', ['max' => '5MB']),
            'event_date.date' => trans('admin.validation.date'),
            'location.string' => trans('admin.validation.string'),
            'location.max' => trans('admin.validation.max255', ['max' => 255]),
            'photographer.string' => trans('admin.validation.string'),
            'photographer.max' => trans('admin.validation.max255', ['max' => 100]),
            'status.required' => trans('admin.validation.required'),
            'is_featured.boolean' => trans('admin.validation.boolean'),
            'display_order.integer' => trans('admin.validation.integer'),
            'display_order.min' => trans('admin.validation.min1', ['min' => 1]),
            'display_order.max' => trans('admin.validation.max9998', ['max' => 9998]),
            'photos.required' => trans('admin.validation.required'),
            'photos.min' => trans('admin.validation.min1', ['min' => 1]),
            'photos.max' => trans('admin.validation.max255', ['max' => 50]),
            'photos.*.image' => trans('admin.validation.image'),
            'photos.*.max' => trans('admin.validation.maxFileSize', ['max' => '10MB']),
            'videos.max' => trans('admin.validation.max255', ['max' => 2]),
            'videos.*.max' => trans('admin.validation.maxFileSize', ['max' => '100MB']),
            'version.required' => trans('admin.validation.required'),
            'version.integer' => trans('admin.validation.integer'),
            'version.min' => trans('admin.validation.min1', ['min' => 1]),
        ];
    }

    protected function failedValidation(Validator $validator): never
    {
        if ($this->expectsJson() && $this->header('X-Inertia') !== 'true') {
            throw new HttpResponseException(response()->json([
                'success' => false,
                'message' => trans('admin.messages.error'),
                'errors' => $validator->errors(),
            ], 422));
        }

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

    protected function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
