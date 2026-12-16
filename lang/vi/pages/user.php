<?php

return [
    'username' => 'Tên đăng nhập',
    'usernamePlaceholder' => 'Nhập tên đăng nhập tối thiểu 6 ký tự',
    'email' => 'Địa chỉ email',
    'emailPlaceholder' => 'Nhập địa chỉ email tài khoản',
    'phone' => 'Số điện thoại',
    'phonePlaceholder' => 'Nhập số điện thoại gồm 10 chữ số',
    'password' => 'Mật khẩu',
    'passwordPlaceholder' => 'Nhập mật khẩu tối thiểu 6 ký tự',
    'passwordUpdatePlaceholder' => 'Để trống nếu không muốn thay đổi mật khẩu',
    'isActive' => 'Trạng thái hoạt động',
    'twoFactorEnabled' => 'Xác thực hai bước (2FA)',
    'lockedUntil' => 'Khóa tài khoản đến',
    'lockedUntilPlaceholder' => 'Chọn thời điểm mở khóa (để trống nếu không khóa)',
    'userAvatar' => 'Ảnh đại diện',
    'imageQr' => 'Mã QR cá nhân',
    'roles' => 'Vai trò',
    'lastLoginAt' => 'Đăng nhập gần nhất',
    'lastLoginIp' => 'IP đăng nhập gần nhất',
    'loginAttempts' => 'Số lần đăng nhập sai',

    'statuses' => [
        'active' => 'Đang hoạt động',
        'inactive' => 'Ngừng hoạt động',
        'locked' => 'Đang bị khóa',
    ],

    'stats' => [
        'total' => 'Tổng tài khoản',
        'active' => 'Đang hoạt động',
        'inactive' => 'Ngừng hoạt động',
        'locked' => 'Đang bị khóa',
    ],

    'validation' => [
        'phoneRegex' => 'Số điện thoại phải gồm đúng 10 chữ số.',
    ],

    'messages' => [
        'cannotDeleteSelf' => 'Không thể xóa tài khoản đang đăng nhập.',
        'cannotLockSelf' => 'Không thể khóa hoặc vô hiệu hóa tài khoản đang đăng nhập.',
        'lockUpdated' => 'Cập nhật trạng thái khóa tài khoản thành công.',
    ],

    'table' => [
        'index' => 'STT',
        'username' => 'Tên đăng nhập',
        'email' => 'Địa chỉ email',
        'phone' => 'Số điện thoại',
        'roles' => 'Vai trò',
        'isActive' => 'Trạng thái',
        'twoFactorEnabled' => 'Bảo mật 2FA',
        'lastLoginAt' => 'Đăng nhập gần nhất',
        'lockedUntil' => 'Khóa đến',
        'createdAt' => 'Ngày tạo',
        'createdBy' => 'Người tạo',
        'updatedAt' => 'Cập nhật lúc',
        'updatedBy' => 'Người cập nhật',
        'actions' => 'Thao tác',
        'search' => 'Tìm kiếm theo tên đăng nhập, email hoặc số điện thoại',
        'placeholderSearch' => 'Nhập tên đăng nhập, email hoặc số điện thoại',
        'emptyTitle' => 'Chưa có tài khoản người dùng nào',
        'emptyDescription' => 'Nhấn nút Tạo mới để thêm tài khoản người dùng đầu tiên.',
    ],
];
