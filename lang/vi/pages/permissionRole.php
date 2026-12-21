<?php

return [
    'role' => 'Vai trò',
    'rolePlaceholder' => 'Chọn vai trò',
    'permission' => 'Quyền hạn',
    'permissionPlaceholder' => 'Chọn quyền hạn cần gán',
    'isActive' => 'Trạng thái hoạt động',
    'alreadyAssigned' => 'Đã gán cho vai trò này',
    'revokeHintTitle' => 'Lưu ý khi thu hồi quyền của vai trò',
    'revokeHint' => 'Để thu hồi quyền khỏi vai trò, hãy xóa bản ghi phân quyền (nút Xóa) hoặc tắt "Trạng thái hoạt động". Không đổi sang vai trò hoặc quyền hạn khác nếu chỉ muốn thu hồi quyền.',

    'stats' => [
        'total' => 'Tổng phân quyền',
        'active' => 'Đang hoạt động',
        'inactive' => 'Ngừng hoạt động',
    ],

    'validation' => [
        'uniqueAssignment' => 'Vai trò này đã được gán quyền hạn đã chọn.',
        'uniqueResourceAction' => 'Vai trò này đã có quyền với cùng tài nguyên và hành động này.',
    ],

    'messages' => [
        'onlySuperadminCanManageSuperadmin' => 'Chỉ tài khoản superadmin mới có quyền gán, chỉnh sửa hoặc thu hồi phân quyền của vai trò superadmin.',
        'cannotRevokeOwnManagementPermission' => 'Không thể tắt hoặc xóa quyền quản trị phân quyền cốt lõi của superadmin hoặc quyền duy nhất mà tài khoản của bạn đang sử dụng.',
        'protectedPermissionNotice' => 'Bản ghi này bảo vệ quyền quản trị phân quyền cốt lõi nên không thể tắt hoạt động hoặc xóa để tránh tự khóa quyền.',
    ],

    'table' => [
        'index' => 'STT',
        'role' => 'Vai trò',
        'permission' => 'Quyền hạn',
        'isActive' => 'Trạng thái',
        'createdAt' => 'Ngày tạo',
        'createdBy' => 'Người tạo',
        'updatedAt' => 'Cập nhật lúc',
        'updatedBy' => 'Người cập nhật',
        'actions' => 'Thao tác',
        'search' => 'Tìm kiếm theo tên vai trò, tên quyền, tài nguyên hoặc hành động',
        'placeholderSearch' => 'Nhập tên vai trò hoặc quyền hạn',
        'emptyTitle' => 'Chưa có phân quyền vai trò nào',
        'emptyDescription' => 'Nhấn nút Tạo mới để gán quyền hạn cho vai trò.',
    ],
];
