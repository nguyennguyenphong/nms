<?php

return [
    'permissionName' => 'Tên quyền hạn',
    'permissionNamePlaceholder' => 'Nhập tên quyền hạn (ví dụ: Quản lý bài viết)',
    'resource' => 'Tài nguyên (Resource)',
    'resourcePlaceholder' => 'Chọn tài nguyên (table_name)',
    'action' => 'Hành động (Action)',
    'actionPlaceholder' => 'Chọn hành động',
    'actionOptions' => [
        'create' => 'create - Thêm mới',
        'read' => 'read - Xem',
        'update' => 'update - Cập nhật',
        'delete' => 'delete - Xóa',
    ],
    'description' => 'Mô tả',
    'descriptionPlaceholder' => 'Nhập mô tả chi tiết cho quyền hạn',
    'isActive' => 'Trạng thái hoạt động',

    'alreadyExists' => 'Đã tồn tại',

    'stats' => [
        'total' => 'Tổng quyền hạn',
        'active' => 'Đang hoạt động',
        'inactive' => 'Ngừng hoạt động',
    ],

    'validation' => [
        'resourceActionUnique' => 'Cặp tài nguyên và hành động này đã tồn tại.',
        'identifierFormat' => 'Chỉ chấp nhận chữ thường, chữ số, gạch dưới (_) hoặc gạch ngang (-).',
        'invalidAction' => 'Hành động phải thuộc danh sách chuẩn (create, read, update, delete).',
        'invalidResource' => 'Tài nguyên không tồn tại hoặc chưa được kích hoạt trong bảng models.',
    ],

    'messages' => [
        'cannotDeleteAssigned' => 'Không thể xóa quyền hạn đang được gán cho vai trò. Vui lòng gỡ quyền khỏi vai trò trước.',
        'cannotDisableCorePermission' => 'Quyền quản trị phân quyền cốt lõi không được phép ngừng kích hoạt hoặc thay đổi tài nguyên/hành động để tránh khóa hệ thống.',
        'cannotDeleteCorePermission' => 'Không thể xóa quyền quản trị phân quyền cốt lõi của hệ thống.',
        'coreProtectedNotice' => 'Đây là quyền quản trị phân quyền cốt lõi nên tài nguyên, hành động và trạng thái hoạt động luôn được khóa bảo vệ chống tự khóa quyền.',
    ],

    'table' => [
        'index' => 'STT',
        'permissionName' => 'Tên quyền hạn',
        'resource' => 'Tài nguyên',
        'action' => 'Hành động',
        'description' => 'Mô tả',
        'rolesCount' => 'Vai trò',
        'isActive' => 'Trạng thái',
        'createdAt' => 'Ngày tạo',
        'createdBy' => 'Người tạo',
        'updatedAt' => 'Cập nhật lúc',
        'updatedBy' => 'Người cập nhật',
        'actions' => 'Thao tác',
        'search' => 'Tìm kiếm theo tên quyền, tài nguyên, hành động hoặc mô tả',
        'placeholderSearch' => 'Nhập tên quyền, tài nguyên hoặc hành động',
        'emptyTitle' => 'Chưa có quyền hạn nào',
        'emptyDescription' => 'Nhấn nút Tạo mới để thêm quyền hạn đầu tiên.',
    ],
];
