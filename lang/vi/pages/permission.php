<?php

return [
    'permissionName' => 'Tên quyền hạn',
    'permissionNamePlaceholder' => 'Nhập tên quyền hạn (ví dụ: Quản lý bài viết)',
    'resource' => 'Tài nguyên (Resource)',
    'resourcePlaceholder' => 'Ví dụ: news, events, users',
    'action' => 'Hành động (Action)',
    'actionPlaceholder' => 'Ví dụ: create, read, update, delete',
    'description' => 'Mô tả',
    'descriptionPlaceholder' => 'Nhập mô tả chi tiết cho quyền hạn',
    'isActive' => 'Trạng thái hoạt động',

    'stats' => [
        'total' => 'Tổng quyền hạn',
        'active' => 'Đang hoạt động',
        'inactive' => 'Ngừng hoạt động',
    ],

    'validation' => [
        'resourceActionUnique' => 'Cặp tài nguyên và hành động này đã tồn tại.',
        'identifierFormat' => 'Chỉ chấp nhận chữ thường, chữ số, gạch dưới (_) hoặc gạch ngang (-).',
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
