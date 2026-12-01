<?php

namespace App\Modules\Admin\Presentation\Http\Requests\TempleInfo;

use App\Models\TempleInfo;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use App\Support\HtmlContentSanitizer;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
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
     */
    public function rules(): array
    {
        return $this->isUpdateRequest()
            ? $this->updateRules()
            : $this->storeRules();
    }

    /**
     * Get custom error messages for defined validation rules.
     */
    public function messages(): array
    {
        return $this->isUpdateRequest()
            ? $this->updateMessages()
            : $this->storeMessages();
    }

    /**
     * Handle a failed validation attempt and flash custom toast metadata.
     *
     * @throws HttpResponseException
     */
    protected function failedValidation(Validator $validator)
    {
        return $this->isUpdateRequest()
            ? $this->updateFailedValidation($validator)
            : $this->storeFailedValidation($validator);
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
            'logo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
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
            'logo' => $this->hasFile('logo') ? 'file|image|mimes:jpeg,jpg,png,webp,gif|max:2048' : 'nullable',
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
        return [
            'name.required' => 'Tên nơi thờ tự không được để trống.',
            'name.min' => 'Tên nơi thờ tự phải từ 3 ký tự trở lên.',
            'name.max' => 'Tên nơi thờ tự không được vượt quá 255 ký tự.',

            'slug.required' => 'Đường dẫn (slug) không được để trống.',
            'slug.unique' => 'Đường dẫn định danh này đã tồn tại trên hệ thống.',
            'slug.max' => 'Đường dẫn không được vượt quá 255 ký tự.',

            'address.required' => 'Địa chỉ không được để trống.',
            'address.min' => 'Địa chỉ phải từ 5 ký tự trở lên.',
            'address.max' => 'Địa chỉ không được vượt quá 500 ký tự.',

            'founding_year.required' => 'Năm thành lập không được để trống.',
            'founding_year.integer' => 'Năm thành lập phải là một số nguyên hợp lệ.',
            'founding_year.min' => 'Năm thành lập không hợp lệ.',
            'founding_year.max' => 'Năm thành lập không được lớn hơn năm hiện tại.',

            'description.max' => 'Mô tả không được vượt quá 2000 ký tự.',

            'history.min' => 'Nội dung lịch sử quá ngắn, vui lòng bổ sung chi tiết.',
            'history.required' => 'Vui lòng nhập lịch sử hình thành hoặc nội dung giới thiệu.',

            'open_hours.required' => 'Giờ mở cửa không được để trống.',
            'open_hours.date_format' => 'Giờ mở cửa phải tuân theo định dạng Giờ:Phút:Giây (HH:MM:SS).',

            'close_hours.required' => 'Giờ đóng cửa không được để trống.',
            'close_hours.date_format' => 'Giờ đóng cửa phải tuân theo định dạng Giờ:Phút:Giây (HH:MM:SS).',
            'close_hours.after' => 'Giờ đóng cửa phải là mốc thời gian sau giờ mở cửa.',

            'phone.required' => 'Số điện thoại không được để trống.',
            'phone.regex' => 'Số điện thoại không đúng định dạng (chỉ chứa số, từ 10 đến 15 ký tự).',

            'email.required' => 'Địa chỉ email không được để trống.',
            'email.email' => 'Địa chỉ email không đúng định dạng.',
            'email.max' => 'Email không được vượt quá 100 ký tự.',

            'contact_person.required' => 'Tên người liên hệ không được để trống.',
            'contact_person.string' => 'Tên người liên hệ phải là một chuỗi ký tự.',
            'contact_person.max' => 'Tên người liên hệ không được vượt quá 255 ký tự.',
            'contact_person.min' => 'Tên người liên hệ phải từ 3 ký tự trở lên.',

            'logo.required' => 'Vui lòng tải lên ảnh logo.',
            'logo.image' => 'Logo phải là một tệp hình ảnh hợp lệ.',
            'logo.mimes' => 'Logo phải có định dạng JPEG, JPG hoặc PNG.',
            'logo.max' => 'Dung lượng logo không được vượt quá 2 MB.',

            'slogan.required' => 'Slogan không được để trống.',
            'slogan.min' => 'Slogan phải từ 3 ký tự trở lên.',
            'slogan.max' => 'Slogan không được vượt quá 200 ký tự.',

            'facebook_url.url' => 'Đường dẫn Facebook không đúng định dạng URL.',
            'facebook_url.max' => 'Đường dẫn Facebook không được vượt quá 255 ký tự.',
            'youtube_url.url' => 'Đường dẫn Youtube không đúng định dạng URL.',
            'youtube_url.max' => 'Đường dẫn Youtube không được vượt quá 255 ký tự.',
            'tiktok_url.url' => 'Đường dẫn TikTok không đúng định dạng URL.',
            'tiktok_url.max' => 'Đường dẫn TikTok không được vượt quá 255 ký tự.',
            'zalo_url.url' => 'Đường dẫn Zalo không đúng định dạng URL.',
            'zalo_url.max' => 'Đường dẫn Zalo không được vượt quá 255 ký tự.',

            'bank_account_name.max' => 'Tên chủ tài khoản không được vượt quá 255 ký tự.',
            'bank_account_number.max' => 'Số tài khoản không được vượt quá 50 ký tự.',
            'bank_name.max' => 'Tên ngân hàng không được vượt quá 255 ký tự.',
            'tax_code.max' => 'Mã số thuế không được vượt quá 50 ký tự.',

            'map_embedded.required' => 'Đoạn mã nhúng bản đồ không được để trống.',

            'map_latitude.numeric' => 'Vĩ độ bản đồ phải là một giá trị số.',
            'map_latitude.between' => 'Vĩ độ bản đồ nằm ngoài phạm vi hợp lệ (-90 đến 90 độ).',
            'map_longitude.numeric' => 'Kinh độ bản đồ phải là một giá trị số.',
            'map_longitude.between' => 'Kinh độ bản đồ nằm ngoài phạm vi hợp lệ (-180 đến 180 độ).',

            'future_direction_title.string' => 'Tiêu đề định hướng tương lai phải là một chuỗi ký tự.',
            'future_direction_title.max' => 'Tiêu đề khẩu hiệu không được vượt quá 255 ký tự.',

            'orientation_content.string' => 'Nội dung định hướng phải là một chuỗi ký tự.',

            'orientation_slogan.string' => 'Slogan định hướng phải là một chuỗi ký tự.',
            'orientation_slogan.max' => 'Sứ mệnh không được vượt quá 255 ký tự.',
        ];
    }

    private function updateMessages(): array
    {
        return [
            'name.required' => 'Tên nơi thờ tự không được để trống.',
            'name.min' => 'Tên nơi thờ tự phải từ 3 ký tự trở lên.',
            'name.max' => 'Tên nơi thờ tự không được vượt quá 255 ký tự.',

            'slug.required' => 'Đường dẫn định danh (slug) không được để trống.',
            'slug.unique' => 'Đường dẫn định danh này đã tồn tại trên một cấu hình khác.',
            'slug.max' => 'Đường dẫn không được vượt quá 255 ký tự.',

            'address.required' => 'Địa chỉ không được để trống.',
            'address.min' => 'Địa chỉ phải từ 5 ký tự trở lên.',
            'address.max' => 'Địa chỉ không được vượt quá 500 ký tự.',

            'founding_year.required' => 'Năm thành lập không được để trống.',
            'founding_year.integer' => 'Năm thành lập phải là số nguyên hợp lệ.',
            'founding_year.min' => 'Năm thành lập không hợp lệ.',
            'founding_year.max' => 'Năm thành lập không được lớn hơn năm hiện tại.',

            'description.max' => 'Mô tả không được vượt quá 2000 ký tự.',

            'history.min' => 'Nội dung lịch sử quá ngắn, vui lòng bổ sung chi tiết.',
            'history.required' => 'Vui lòng nhập lịch sử hình thành hoặc nội dung giới thiệu.',

            'open_hours.required' => 'Giờ mở cửa không được để trống.',
            'open_hours.date_format' => 'Giờ mở cửa phải đúng định dạng Giờ:Phút:Giây (HH:MM:SS).',

            'close_hours.required' => 'Giờ đóng cửa không được để trống.',
            'close_hours.date_format' => 'Giờ đóng cửa phải đúng định dạng Giờ:Phút:Giây (HH:MM:SS).',
            'close_hours.after' => 'Giờ đóng cửa phải là mốc thời gian sau giờ mở cửa.',

            'phone.required' => 'Số điện thoại không được để trống.',
            'phone.regex' => 'Số điện thoại không đúng định dạng (chỉ chứa số, từ 10 đến 15 ký tự).',

            'email.required' => 'Địa chỉ email không được để trống.',
            'email.email' => 'Địa chỉ email không đúng định dạng.',
            'email.max' => 'Email không được vượt quá 100 ký tự.',

            'contact_person.required' => 'Tên người liên hệ không được để trống.',
            'contact_person.string' => 'Tên người liên hệ phải là một chuỗi ký tự.',
            'contact_person.max' => 'Tên người liên hệ không được vượt quá 255 ký tự.',
            'contact_person.min' => 'Tên người liên hệ phải từ 3 ký tự trở lên.',

            'logo.image' => 'Logo phải là một tệp hình ảnh hợp lệ.',
            'logo.mimes' => 'Logo phải có định dạng JPEG, JPG hoặc PNG.',
            'logo.max' => 'Dung lượng logo không được vượt quá 2 MB.',

            'slogan.required' => 'Slogan không được để trống.',
            'slogan.min' => 'Slogan phải từ 3 ký tự trở lên.',
            'slogan.max' => 'Slogan không được vượt quá 200 ký tự.',

            'facebook_url.url' => 'Đường dẫn Facebook không đúng định dạng URL.',
            'facebook_url.max' => 'Đường dẫn Facebook không được vượt quá 255 ký tự.',
            'youtube_url.url' => 'Đường dẫn Youtube không đúng định dạng URL.',
            'youtube_url.max' => 'Đường dẫn Youtube không được vượt quá 255 ký tự.',
            'tiktok_url.url' => 'Đường dẫn TikTok không đúng định dạng URL.',
            'tiktok_url.max' => 'Đường dẫn TikTok không được vượt quá 255 ký tự.',
            'zalo_url.url' => 'Đường dẫn Zalo không đúng định dạng URL.',
            'zalo_url.max' => 'Đường dẫn Zalo không được vượt quá 255 ký tự.',

            'bank_account_name.max' => 'Tên chủ tài khoản không được vượt quá 255 ký tự.',
            'bank_account_number.max' => 'Số tài khoản không được vượt quá 50 ký tự.',
            'bank_name.max' => 'Tên ngân hàng không được vượt quá 255 ký tự.',
            'tax_code.max' => 'Mã số thuế không được vượt quá 50 ký tự.',

            'map_embedded.required' => 'Đoạn mã nhúng bản đồ không được để trống.',

            'map_latitude.numeric' => 'Vĩ độ bản đồ phải là một giá trị số thực.',
            'map_latitude.between' => 'Vĩ độ bản đồ phải nằm trong khoảng từ -90 đến 90 độ.',
            'map_longitude.numeric' => 'Kinh độ bản đồ phải là một giá trị số thực.',
            'map_longitude.between' => 'Kinh độ bản đồ phải nằm trong khoảng từ -180 đến 180 độ.',

            'future_direction_title.string' => 'Tiêu đề định hướng tương lai phải là một chuỗi ký tự.',
            'future_direction_title.max' => 'Tiêu đề khẩu hiệu không được vượt quá 255 ký tự.',

            'orientation_content.string' => 'Nội dung định hướng phải là một chuỗi ký tự.',

            'orientation_slogan.string' => 'Slogan định hướng phải là một chuỗi ký tự.',
            'orientation_slogan.max' => 'Sứ mệnh không được vượt quá 255 ký tự.',
        ];
    }

    private function storeFailedValidation(Validator $validator)
    {
        $errorArray = $validator->errors()->all();
        $message = count($errorArray) > 0 ? $errorArray[0] : 'Dữ liệu không hợp lệ. Vui lòng kiểm tra lại.';

        throw new HttpResponseException(
            redirect()->back()
                ->withInput()
                ->withErrors($validator)
                ->with('toast', [
                    'type' => 'error',
                    'message' => $message,
                ])
        );
    }

    private function updateFailedValidation(Validator $validator)
    {
        $errorArray = $validator->errors()->all();
        $message = count($errorArray) > 0 ? $errorArray[0] : 'Dữ liệu chỉnh sửa không hợp lệ. Vui lòng kiểm tra lại.';

        throw new HttpResponseException(
            redirect()->back()
                ->withInput()
                ->withErrors($validator)
                ->with('toast', [
                    'type' => 'error',
                    'message' => $message,
                ])
        );
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
