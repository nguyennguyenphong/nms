<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\MemorialTablet;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class MemorialTabletRequest extends BaseFormRequest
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
            'tablet_type' => 'nullable|string',
            'registrant_buddhist_id' => 'nullable|integer',
            'subject_name' => 'nullable|string',
            'dharma_name' => 'nullable|string',
            'date_of_birth' => 'nullable|string',
            'date_of_death' => 'nullable|string',
            'relationship' => 'nullable|string',
            'location_in_hall' => 'nullable|string',
            'start_date' => 'nullable|string',
            'end_date' => 'nullable|string',
            'fee_donation_id' => 'nullable|integer',
            'status' => 'nullable|string',
            'note' => 'nullable|string',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tablet_type.required' => 'Trường Tablet Type không được để trống.',
            'tablet_type.string' => 'Trường Tablet Type phải là chuỗi ký tự.',
            'registrant_buddhist_id.required' => 'Trường Registrant Buddhist Id không được để trống.',
            'registrant_buddhist_id.integer' => 'Trường Registrant Buddhist Id phải là số nguyên.',
            'subject_name.required' => 'Trường Subject Name không được để trống.',
            'subject_name.string' => 'Trường Subject Name phải là chuỗi ký tự.',
            'dharma_name.required' => 'Trường Dharma Name không được để trống.',
            'dharma_name.string' => 'Trường Dharma Name phải là chuỗi ký tự.',
            'date_of_birth.required' => 'Trường Date Of Birth không được để trống.',
            'date_of_birth.string' => 'Trường Date Of Birth phải là chuỗi ký tự.',
            'date_of_death.required' => 'Trường Date Of Death không được để trống.',
            'date_of_death.string' => 'Trường Date Of Death phải là chuỗi ký tự.',
            'relationship.required' => 'Trường Relationship không được để trống.',
            'relationship.string' => 'Trường Relationship phải là chuỗi ký tự.',
            'location_in_hall.required' => 'Trường Location In Hall không được để trống.',
            'location_in_hall.string' => 'Trường Location In Hall phải là chuỗi ký tự.',
            'start_date.required' => 'Trường Start Date không được để trống.',
            'start_date.string' => 'Trường Start Date phải là chuỗi ký tự.',
            'end_date.required' => 'Trường End Date không được để trống.',
            'end_date.string' => 'Trường End Date phải là chuỗi ký tự.',
            'fee_donation_id.required' => 'Trường Fee Donation Id không được để trống.',
            'fee_donation_id.integer' => 'Trường Fee Donation Id phải là số nguyên.',
            'status.required' => 'Trường Status không được để trống.',
            'status.string' => 'Trường Status phải là chuỗi ký tự.',
            'note.required' => 'Trường Note không được để trống.',
            'note.string' => 'Trường Note phải là chuỗi ký tự.',
        ];
    }
}
