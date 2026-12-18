<?php

return [
    'title' => 'Tiêu đề trang',
    'titlePlaceholder' => 'Nhập tiêu đề trang (ví dụ: Điều khoản sử dụng)',
    'slug' => 'Đường dẫn (Slug)',
    'slugPlaceholder' => 'dieu-khoan-su-dung',
    'slugSystemLocked' => 'Trang tĩnh hệ thống không được thay đổi đường dẫn định danh.',
    'version' => 'Phiên bản',
    'versionPlaceholder' => 'Ví dụ: 1.0, 2.0',
    'content' => 'Nội dung trang',
    'contentPlaceholder' => 'Soạn thảo nội dung chi tiết cho trang tĩnh...',
    'isActive' => 'Kích hoạt hiển thị',
    'isSystem' => 'Trang mặc định hệ thống',
    'systemNoticeTitle' => 'Trang tĩnh hệ thống được bảo vệ',
    'systemNotice' => 'Đây là trang tĩnh bắt buộc của hệ thống nên không thể xóa và đường dẫn (slug) được giữ cố định để đảm bảo liên kết ổn định.',
    'cannotDeleteSystem' => 'Không thể xóa trang tĩnh mặc định của hệ thống.',

    'badges' => [
        'active' => 'Đang hiển thị',
        'inactive' => 'Tạm ẩn',
        'system' => 'Hệ thống',
        'custom' => 'Tùy chỉnh',
    ],

    'stats' => [
        'total' => 'Tổng số trang',
        'active' => 'Đang hiển thị',
        'system' => 'Trang hệ thống',
        'custom' => 'Trang tùy chỉnh',
    ],

    'filters' => [
        'allStatuses' => 'Tất cả trạng thái',
        'allTypes' => 'Tất cả phân loại',
    ],

    'validation' => [
        'slugFormat' => 'Đường dẫn chỉ chấp nhận chữ thường, chữ số và dấu gạch ngang (-).',
    ],

    'table' => [
        'index' => 'STT',
        'title' => 'Tiêu đề trang',
        'slug' => 'Đường dẫn (Slug)',
        'version' => 'Phiên bản',
        'isActive' => 'Trạng thái',
        'isSystem' => 'Phân loại',
        'metaTitle' => 'Meta Title',
        'createdAt' => 'Ngày tạo',
        'createdBy' => 'Người tạo',
        'updatedAt' => 'Cập nhật lúc',
        'updatedBy' => 'Người cập nhật',
        'actions' => 'Thao tác',
        'search' => 'Tìm theo tiêu đề, slug, phiên bản hoặc Meta Title',
        'placeholderSearch' => 'Nhập tiêu đề, slug hoặc phiên bản',
        'emptyTitle' => 'Chưa có trang tĩnh nào',
        'emptyDescription' => 'Nhấn nút Tạo mới để thêm trang tĩnh.',
    ],
];
