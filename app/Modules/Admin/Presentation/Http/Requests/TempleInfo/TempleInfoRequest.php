<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleInfo;

use App\Models\TempleInfo;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use App\Modules\Common\Infrastructure\Support\HtmlContentSanitizer;
use Illuminate\Support\Str;

class TempleInfoRequest extends BaseFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare the data for validation by auto-generating the slug and sanitizing time formats.
     */
    protected function prepareForValidation(): void
    {
        if ($this->exists('remove_logo')) {
            $this->merge([
                'remove_logo' => $this->normalizeBooleanInput($this->input('remove_logo')),
            ]);
        }

        if ($this->exists('logo_removed')) {
            $this->merge([
                'logo_removed' => $this->normalizeBooleanInput($this->input('logo_removed')),
            ]);
        }

        $history = $this->input('history');
        if (is_string($history)) {
            $this->merge([
                'history' => app(HtmlContentSanitizer::class)->sanitize($history, 'full'),
            ]);
        }

        if ($this->isUpdateRequest()) {
            $this->updatePrepareForValidation();

            return;
        }

        $this->storePrepareForValidation();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return $this->isUpdateRequest()
            ? $this->updateRules()
            : $this->storeRules();
    }

    /**
     * Get custom error messages for defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return $this->isUpdateRequest()
            ? $this->updateMessages()
            : $this->storeMessages();
    }

    private function storePrepareForValidation(): void
    {
        // Generate the internal slug because it is no longer editable in the admin form.
        if ($this->has('name') && ! $this->filled('slug')) {
            $this->merge([
                'slug' => Str::slug($this->input('name')),
            ]);
        }

        // Sanitize time inputs into a rigid H:i:s structure
        $openHours = $this->input('open_hours') ? trim($this->input('open_hours')) : null;
        $closeHours = $this->input('close_hours') ? trim($this->input('close_hours')) : null;

        if ($openHours && strtotime($openHours) !== false) {
            $openHours = date('H:i:s', strtotime($openHours));
        }

        if ($closeHours && strtotime($closeHours) !== false) {
            $closeHours = date('H:i:s', strtotime($closeHours));
        }

        $this->merge([
            'open_hours' => $openHours,
            'close_hours' => $closeHours,
        ]);
    }

    private function updatePrepareForValidation(): void
    {
        // Preserve the internal slug when the form does not expose it.
        if ($this->has('name') && ! $this->filled('slug')) {
            $slug = TempleInfo::query()
                ->where('id', $this->route('id'))
                ->value('slug');

            $this->merge(['slug' => $slug ?: Str::slug($this->input('name'))]);
        }

        // Sanitize time inputs into a rigid H:i:s structure if they are filled
        $openHours = $this->input('open_hours') ? trim($this->input('open_hours')) : null;
        $closeHours = $this->input('close_hours') ? trim($this->input('close_hours')) : null;

        if ($openHours && strtotime($openHours) !== false) {
            $openHours = date('H:i:s', strtotime($openHours));
        }

        if ($closeHours && strtotime($closeHours) !== false) {
            $closeHours = date('H:i:s', strtotime($closeHours));
        }

        // Only merge back if values were explicitly provided to avoid overwriting with null
        if ($openHours) {
            $this->merge(['open_hours' => $openHours]);
        }
        if ($closeHours) {
            $this->merge(['close_hours' => $closeHours]);
        }
    }

    private function storeRules(): array
    {
        return [
            // Database NOT NULL constraint requires 'required'
            'name' => 'required|string|min:3|max:255',
            'slug' => 'required|string|max:255|unique:temple_info,slug',
            'address' => 'required|string|min:5|max:500',
            'founding_year' => [
                'required',
                'integer',
                'min:1',
                'max:'.now()->year,
            ],
            'description' => 'nullable|string|max:2000', // DB: NULL
            'history' => ['required', 'string', 'min:5', new TempleInfoHistoryRule],

            // Operational Hours (DB: TIME NOT NULL)
            'open_hours' => 'required|date_format:H:i:s',
            'close_hours' => 'required|date_format:H:i:s|after:open_hours',

            // Contact & Identity
            'phone' => 'required|string|regex:/^[0-9]{10,15}$/',
            'email' => 'required|email|max:100',
            'contact_person' => 'required|string|min:3|max:255',
            'logo' => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:2048',
            'slogan' => 'required|string|min:3|max:200',

            // Socials
            'facebook_url' => 'nullable|url|max:255',
            'youtube_url' => 'nullable|url|max:255',
            'tiktok_url' => 'nullable|url|max:255',
            'zalo_url' => 'nullable|url|max:255',

            // Bank details & Tax info
            'bank_account_name' => 'nullable|string|max:255',
            'bank_account_number' => 'nullable|string|max:50',
            'bank_name' => 'nullable|string|max:255',
            'tax_code' => 'nullable|string|max:50',

            // Map configurations
            'map_embedded' => 'required|string', // DB: TEXT NOT NULL
            'map_latitude' => 'nullable|numeric|between:-90,90', // DB: DECIMAL NULL
            'map_longitude' => 'nullable|numeric|between:-180,180', // DB: DECIMAL NULL
            'future_direction_title' => 'nullable|string|max:255',
            'orientation_content' => 'nullable|string',
            'orientation_slogan' => 'nullable|string|max:255',
        ];
    }

    private function updateRules(): array
    {
        // Resolve the current record ID for the unique validation exclusion.
        $id = $this->route('id');
        $recordId = null;
        if ($id) {
            $recordId = TempleInfo::where('id', $id)->value('id');
        }

        return [
            // 'id'            => 'required|integer|exists:temple_info,id',
            'name' => 'required|string|min:3|max:255',
            'slug' => 'required|string|max:255|unique:temple_info,slug,'.$recordId,
            'address' => 'required|string|min:5|max:500',
            'founding_year' => 'required|integer|min:1|max:'.now()->year,
            'description' => 'nullable|string|max:2000',
            'history' => ['required', 'string', 'min:5', new TempleInfoHistoryRule($this->route('id'))],

            // Operational Hours
            'open_hours' => 'required|date_format:H:i:s',
            'close_hours' => 'required|date_format:H:i:s|after:open_hours',

            // Contact & Identity
            'phone' => 'required|string|regex:/^[0-9]{10,15}$/',
            'email' => 'required|email|max:100',
            'contact_person' => 'required|string|min:3|max:255',
            'logo' => $this->hasFile('logo') ? 'file|image|mimes:jpeg,jpg,png,webp,gif|max:2048' : 'nullable|string',
            'remove_logo' => 'nullable|boolean',
            'logo_removed' => 'nullable|boolean',
            'slogan' => 'required|string|min:3|max:200',

            // Socials
            'facebook_url' => 'nullable|url|max:255',
            'youtube_url' => 'nullable|url|max:255',
            'tiktok_url' => 'nullable|url|max:255',
            'zalo_url' => 'nullable|url|max:255',

            // Bank details & Tax info
            'bank_account_name' => 'nullable|string|max:255',
            'bank_account_number' => 'nullable|string|max:50',
            'bank_name' => 'nullable|string|max:255',
            'tax_code' => 'nullable|string|max:50',

            // Map configurations
            'map_embedded' => 'required|string', // Keep the validation key aligned with the form field.
            'map_latitude' => 'nullable|numeric|between:-90,90',
            'map_longitude' => 'nullable|numeric|between:-180,180',
            'future_direction_title' => 'nullable|string|max:255',
            'orientation_content' => 'nullable|string',
            'orientation_slogan' => 'nullable|string|max:255',
            'version' => 'required|integer|min:1',
        ];
    }

    private function storeMessages(): array
    {
        return $this->commonMessages();
    }

    private function updateMessages(): array
    {
        return [
            'version.required' => trans('admin.validation.required'),
            'version.integer' => trans('admin.validation.integer'),
            'version.min' => trans('admin.validation.min1', ['min' => 1]),
            ...$this->commonMessages(),
        ];
    }

    /**
     * @return array<string, string>
     */
    private function commonMessages(): array
    {
        return [
            'name.required' => trans('admin.validation.required'),
            'name.min' => trans('admin.validation.min3', ['min' => 3]),
            'name.max' => trans('admin.validation.max255', ['max' => 255]),

            'slug.required' => trans('admin.validation.required'),
            'slug.unique' => trans('admin.validation.unique'),
            'slug.max' => trans('admin.validation.max255', ['max' => 255]),

            'address.required' => trans('admin.validation.required'),
            'address.min' => trans('admin.validation.min5', ['min' => 5]),
            'address.max' => trans('admin.validation.max500', ['max' => 500]),

            'founding_year.required' => trans('admin.validation.required'),
            'founding_year.integer' => trans('admin.validation.integer'),
            'founding_year.min' => trans('admin.validation.min1', ['min' => 1]),
            'founding_year.max' => trans('admin.validation.maxYear', ['max' => now()->year]),

            'description.max' => trans('admin.validation.max2000', ['max' => 2000]),

            'history.required' => trans('admin.validation.historyRequired'),
            'history.min' => trans('admin.validation.min5', ['min' => 5]),

            'open_hours.required' => trans('admin.validation.required'),
            'open_hours.date_format' => trans('admin.validation.timeFormat'),

            'close_hours.required' => trans('admin.validation.required'),
            'close_hours.date_format' => trans('admin.validation.timeFormat'),
            'close_hours.after' => trans('admin.validation.afterOpenHours'),

            'phone.required' => trans('admin.validation.required'),
            'phone.regex' => trans('admin.validation.phoneDigits'),

            'email.required' => trans('admin.validation.required'),
            'email.email' => trans('admin.validation.email'),
            'email.max' => trans('admin.validation.max100', ['max' => 100]),

            'contact_person.required' => trans('admin.validation.required'),
            'contact_person.string' => trans('admin.validation.string'),
            'contact_person.max' => trans('admin.validation.max255', ['max' => 255]),
            'contact_person.min' => trans('admin.validation.min3', ['min' => 3]),

            'logo.required' => trans('admin.validation.required'),
            'logo.image' => trans('admin.validation.image'),
            'logo.mimes' => trans('admin.validation.mimes', ['mimes' => 'jpeg, jpg, png, webp, gif']),
            'logo.max' => trans('admin.validation.maxFileSize', ['max' => '2 MB']),

            'slogan.required' => trans('admin.validation.required'),
            'slogan.min' => trans('admin.validation.min3', ['min' => 3]),
            'slogan.max' => trans('admin.validation.max200', ['max' => 200]),

            'facebook_url.url' => trans('admin.validation.url'),
            'facebook_url.max' => trans('admin.validation.max255', ['max' => 255]),
            'youtube_url.url' => trans('admin.validation.url'),
            'youtube_url.max' => trans('admin.validation.max255', ['max' => 255]),
            'tiktok_url.url' => trans('admin.validation.url'),
            'tiktok_url.max' => trans('admin.validation.max255', ['max' => 255]),
            'zalo_url.url' => trans('admin.validation.url'),
            'zalo_url.max' => trans('admin.validation.max255', ['max' => 255]),

            'bank_account_name.max' => trans('admin.validation.max255', ['max' => 255]),
            'bank_account_number.max' => trans('admin.validation.max50', ['max' => 50]),
            'bank_name.max' => trans('admin.validation.max255', ['max' => 255]),
            'tax_code.max' => trans('admin.validation.max50', ['max' => 50]),

            'map_embedded.required' => trans('admin.validation.required'),

            'map_latitude.numeric' => trans('admin.validation.numeric'),
            'map_latitude.between' => trans('admin.validation.between', ['min' => -90, 'max' => 90]),
            'map_longitude.numeric' => trans('admin.validation.numeric'),
            'map_longitude.between' => trans('admin.validation.between', ['min' => -180, 'max' => 180]),

            'future_direction_title.string' => trans('admin.validation.string'),
            'future_direction_title.max' => trans('admin.validation.max255', ['max' => 255]),

            'orientation_content.string' => trans('admin.validation.string'),

            'orientation_slogan.string' => trans('admin.validation.string'),
            'orientation_slogan.max' => trans('admin.validation.max255', ['max' => 255]),
        ];
    }
}
