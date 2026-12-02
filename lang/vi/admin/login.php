<?php

return [
    'title' => 'Đăng nhập',
    'description' => 'Đăng nhập để truy cập hệ thống quản trị.',
    'email' => 'Địa chỉ email',
    'email_placeholder' => 'Nhập địa chỉ email',
    'password' => 'Mật khẩu',
    'password_placeholder' => 'Nhập mật khẩu',
    'remember' => 'Ghi nhớ đăng nhập',
    'forgot_password' => 'Quên mật khẩu?',
    'submit' => 'Đăng nhập',
    'session_expired' => 'Phiên làm việc đã hết hạn do không có thao tác trong một khoảng thời gian. Vui lòng đăng nhập lại.',
    'rate_limited' => 'Bạn thao tác quá nhanh. Vui lòng đợi một chút rồi thử lại.',
    'validation' => [
        'email_required' => 'Email không được để trống.',
        'email_invalid' => 'Email không đúng định dạng.',
        'password_required' => 'Mật khẩu không được để trống.',
        'password_min' => 'Mật khẩu phải chứa ít nhất 6 ký tự.',
    ],
    'errors' => [
        'email_not_found' => 'Tài khoản email không tồn tại trong hệ thống.',
        'account_locked' => 'Tài khoản của bạn tạm thời bị khóa do nhập sai nhiều lần. Vui lòng thử lại sau :minutes phút.',
        'password_incorrect' => 'Mật khẩu đăng nhập không chính xác.',
        'account_inactive' => 'Tài khoản của bạn đang bị khóa hoặc ngưng hoạt động.',
        'access_denied' => 'Bạn không có quyền truy cập vào trang quản trị.',
        'login_failed' => 'Đăng nhập không thành công, vui lòng thử lại.',
        'generic' => 'Đã xảy ra lỗi. Vui lòng thử lại.',
    ],
    'toast' => [
        'success' => 'Đăng nhập thành công!',
    ],
];
