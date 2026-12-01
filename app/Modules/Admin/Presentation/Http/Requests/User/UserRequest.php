<?php

namespace App\Modules\Admin\Presentation\Http\Requests\User;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class UserRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return $this->isUpdateRequest()
            ? $this->updateRules()
            : $this->storeRules();
    }

    public function messages(): array
    {
        return $this->isUpdateRequest()
            ? $this->updateMessages()
            : $this->storeMessages();
    }

    private function storeRules(): array
    {
        return [
            'username' => 'required|string|min:6|unique:users,username',
            'email' => 'required|string|email|unique:users,email',
            'password' => 'required|string|min:6',
            'phone' => 'nullable|string|regex:/^[0-9]{10}$/',
            'is_active' => 'required|integer|in:0,1,2,3',
            'user_avatar' => 'nullable|string',
            'image_qr' => 'nullable|string',
        ];
    }

    private function updateRules(): array
    {
        $code = $this->route('code');

        return [
            'username' => 'required|string|min:6|unique:users,username,'.$code.',code',
            'email' => 'required|string|email|unique:users,email,'.$code.',code',
            'password' => 'nullable|string|min:6',
            'phone' => 'nullable|string|regex:/^[0-9]{10}$/',
            'is_active' => 'required|integer|in:0,1,2,3',
            'user_avatar' => 'nullable|string',
            'image_qr' => 'nullable|string',
            'locked_until' => 'nullable|date',
        ];
    }

    private function storeMessages(): array
    {
        return [
            'username.required' => 'Tên đăng nhập không được để trống.',
            'username.string' => 'Tên đăng nhập phải là chuỗi ký tự.',
            'username.min' => 'Tên đăng nhập phải có ít nhất 6 ký tự.',
            'username.unique' => 'Tên đăng nhập đã tồn tại trong hệ thống.',

            'email.required' => 'Địa chỉ Email không được để trống.',
            'email.string' => 'Địa chỉ Email phải là chuỗi ký tự.',
            'email.email' => 'Địa chỉ Email phải là địa chỉ email hợp lệ.',
            'email.unique' => 'Địa chỉ Email đã tồn tại trong hệ thống.',

            'password.required' => 'Mật khẩu không được để trống.',
            'password.string' => 'Mật khẩu phải là chuỗi ký tự.',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự.',

            'phone.regex' => 'Số điện thoại phải bao gồm đúng 10 chữ số.',

            'is_active.required' => 'Trạng thái tài khoản không được để trống.',
            'is_active.integer' => 'Trạng thái tài khoản phải là số nguyên.',
            'is_active.in' => 'Trạng thái tài khoản không hợp lệ.',
        ];
    }

    private function updateMessages(): array
    {
        return [
            'username.required' => 'Tên đăng nhập không được để trống.',
            'username.string' => 'Tên đăng nhập phải là chuỗi ký tự.',
            'username.min' => 'Tên đăng nhập phải có ít nhất 6 ký tự.',
            'username.unique' => 'Tên đăng nhập đã tồn tại trong hệ thống.',

            'email.required' => 'Địa chỉ Email không được để trống.',
            'email.string' => 'Địa chỉ Email phải là chuỗi ký tự.',
            'email.email' => 'Địa chỉ Email phải là địa chỉ email hợp lệ.',
            'email.unique' => 'Địa chỉ Email đã tồn tại trong hệ thống.',

            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự.',

            'phone.regex' => 'Số điện thoại phải bao gồm đúng 10 chữ số.',

            'is_active.required' => 'Trường User Status không được để trống.',
            'is_active.integer' => 'Trường User Status phải là số nguyên.',
            'is_active.in' => 'Trường User Status không hợp lệ.',
            'locked_until.date' => 'Thời gian khóa tài khoản không đúng định dạng ngày tháng.',
        ];
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
