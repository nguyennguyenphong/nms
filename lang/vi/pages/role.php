<?php

return [
    'roleName' => 'Tên vai trò',
    'roleNamePlaceholder' => 'Nhập tên vai trò (ví dụ: editor, moderator)',
    'description' => 'Mô tả',
    'descriptionPlaceholder' => 'Nhập mô tả ngắn gọn về phạm vi của vai trò',
    'isActive' => 'Trạng thái hoạt động',
    'isSystem' => 'Vai trò hệ thống',
    'systemBadge' => 'Hệ thống',

    'stats' => [
        'total' => 'Tổng vai trò',
        'active' => 'Đang hoạt động',
        'inactive' => 'Ngừng hoạt động',
        'system' => 'Vai trò hệ thống',
    ],

    'messages' => [
        'cannotDeleteSystem' => 'Không thể xóa vai trò hệ thống được bảo vệ.',
        'cannotModifySystem' => 'Không thể đổi tên hoặc ngừng kích hoạt vai trò hệ thống được bảo vệ.',
        'cannotDeleteAssigned' => 'Không thể xóa vai trò đang được gán cho người dùng. Vui lòng thu hồi vai trò khỏi người dùng trước.',
        'onlySuperadminCanManageSuperadmin' => 'Chỉ tài khoản superadmin mới có quyền chỉnh sửa vai trò superadmin.',
        'cannotDeactivateOwnRole' => 'Không thể ngừng kích hoạt vai trò duy nhất mà tài khoản của bạn đang sử dụng để tránh tự khóa quyền.',
    ],

    'table' => [
        'index' => 'STT',
        'roleName' => 'Tên vai trò',
        'description' => 'Mô tả',
        'usersCount' => 'Người dùng',
        'permissionsCount' => 'Quyền hạn',
        'isActive' => 'Trạng thái',
        'createdAt' => 'Ngày tạo',
        'createdBy' => 'Người tạo',
        'updatedAt' => 'Cập nhật lúc',
        'updatedBy' => 'Người cập nhật',
        'actions' => 'Thao tác',
        'search' => 'Tìm kiếm theo tên vai trò hoặc mô tả',
        'placeholderSearch' => 'Nhập tên vai trò hoặc mô tả',
        'emptyTitle' => 'Chưa có vai trò nào',
        'emptyDescription' => 'Nhấn nút Tạo mới để thêm vai trò đầu tiên.',
    ],
];
