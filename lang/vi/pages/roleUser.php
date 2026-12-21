<?php

return [
    'user' => 'Người dùng',
    'userPlaceholder' => 'Chọn tài khoản người dùng',
    'role' => 'Vai trò',
    'rolePlaceholder' => 'Chọn vai trò cần gán',
    'isActive' => 'Hiệu lực gán vai trò',
    'revokeHintTitle' => 'Lưu ý khi thu hồi quyền',
    'revokeHint' => 'Để thu hồi quyền của người dùng khỏi vai trò, hãy xóa người dùng đó khỏi vai trò (nút Xóa) hoặc tắt "Hiệu lực gán vai trò". Không đổi sang tài khoản khác nếu chỉ muốn thu hồi quyền.',

    'statuses' => [
        'active' => 'Đang hiệu lực',
        'revoked' => 'Đã thu hồi',
    ],

    'stats' => [
        'total' => 'Tổng lượt gán',
        'active' => 'Đang hiệu lực',
        'revoked' => 'Đã thu hồi',
    ],

    'validation' => [
        'uniqueAssignment' => 'Người dùng này đã được gán vai trò đã chọn.',
        'inactiveUser' => 'Tài khoản người dùng được chọn đang ngừng hoạt động.',
        'inactiveRole' => 'Vai trò được chọn đang ngừng hoạt động.',
    ],

    'messages' => [
        'cannotRevokeLastSuperadmin' => 'Không thể sửa, thu hồi hoặc xóa phân quyền superadmin đang hoạt động cuối cùng của hệ thống.',
        'onlySuperadminCanManageSuperadmin' => 'Chỉ tài khoản superadmin mới có quyền gán, chỉnh sửa hoặc thu hồi vai trò superadmin.',
        'cannotRevokeOwnActiveRole' => 'Không thể tự thu hồi hoặc xóa vai trò quản trị duy nhất mà tài khoản của bạn đang sử dụng.',
        'protectedAssignmentNotice' => 'Bản ghi gán vai trò này đang bảo vệ quyền quản trị tối thiểu của hệ thống/tài khoản hiện tại nên không thể tắt hiệu lực hoặc xóa.',
    ],

    'table' => [
        'index' => 'STT',
        'user' => 'Người dùng',
        'role' => 'Vai trò',
        'assignedAt' => 'Ngày gán',
        'assignedBy' => 'Người gán',
        'revokedAt' => 'Ngày thu hồi',
        'revokedBy' => 'Người thu hồi',
        'isActive' => 'Trạng thái',
        'createdAt' => 'Ngày tạo',
        'createdBy' => 'Người tạo',
        'updatedAt' => 'Cập nhật lúc',
        'updatedBy' => 'Người cập nhật',
        'actions' => 'Thao tác',
        'search' => 'Tìm kiếm theo tên đăng nhập, email hoặc tên vai trò',
        'placeholderSearch' => 'Nhập tên người dùng, email hoặc vai trò',
        'emptyTitle' => 'Chưa có phân vai trò nào',
        'emptyDescription' => 'Nhấn nút Tạo mới để gán vai trò cho người dùng.',
    ],
];
