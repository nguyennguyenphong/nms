<?php

return [
    'labels' => [
        'name' => 'Tên',
        'slug' => 'Đường dẫn tĩnh (Slug)',
        'description' => 'Mô tả',
        'display_order' => 'Thứ tự hiển thị',
        'status' => 'Trạng thái',
        'email' => 'Email',
        'password' => 'Mật khẩu',
        'password_confirmation' => 'Xác nhận mật khẩu',
        'otp' => 'Mã OTP',
        'search' => 'Tìm kiếm',
    ],
    'placeholders' => [
        'name' => 'Nhập tên...',
        'slug' => 'Để trống để tự động tạo từ tên',
        'description' => 'Nhập mô tả chi tiết...',
        'display_order' => 'Nhập thứ tự (1 - 9998)',
        'email' => 'Nhập địa chỉ email...',
        'password' => 'Nhập mật khẩu...',
        'otp' => 'Nhập mã OTP...',
    ],
    'help' => [
        'slug' => 'Đường dẫn thân thiện SEO, tự động tạo nếu để trống.',
        'active' => 'Bật để hiển thị trên hệ thống.',
    ],
    'validation' => [
        'required' => ':attribute không được để trống.',
        'string' => ':attribute phải là chuỗi ký tự hợp lệ.',
        'integer' => ':attribute phải là số nguyên hợp lệ.',
        'boolean' => ':attribute không hợp lệ.',
        'min' => ':attribute phải có ít nhất :min ký tự.',
        'max' => ':attribute không được vượt quá :max ký tự.',
        'unique' => ':attribute đã tồn tại trong hệ thống.',
    ],
];
