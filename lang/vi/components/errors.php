<?php

return [
    'boundaryTitle' => 'Đã xảy ra lỗi khi tải nội dung',
    'actions' => [
        'goBack' => 'Quay lại',
        'goHome' => 'Trang chủ',
        'goDashboard' => 'Về trang tổng quan',
        'login' => 'Đăng nhập',
        'retry' => 'Thử lại',
        'retryIn' => 'Thử lại sau :seconds giây',
        'reload' => 'Tải lại trang',
    ],
    'labels' => [
        'errorCode' => 'Mã lỗi :code',
        'requestId' => 'Mã truy vết',
        'allowedMethods' => 'Phương thức hỗ trợ',
    ],
    '401' => [
        'headTitle' => '401 - Chưa xác thực',
        'title' => 'Phiên đăng nhập chưa được xác thực',
        'description' => 'Bạn cần đăng nhập để truy cập tài nguyên này hoặc phiên làm việc đã hết hạn.',
    ],
    '403' => [
        'headTitle' => '403 - Không có quyền truy cập',
        'title' => 'Truy cập bị từ chối',
        'description' => 'Bạn không có quyền thực hiện thao tác hoặc truy cập vào trang này.',
    ],
    '404' => [
        'headTitle' => '404 - Không tìm thấy trang',
        'title' => 'Không tìm thấy nội dung yêu cầu',
        'description' => 'Đường dẫn bạn truy cập không tồn tại, đã bị di chuyển hoặc đã bị xóa.',
    ],
    '405' => [
        'headTitle' => '405 - Phương thức không được hỗ trợ',
        'title' => 'Phương thức yêu cầu không hợp lệ',
        'description' => 'Phương thức HTTP được sử dụng không được hỗ trợ cho đường dẫn này.',
    ],
    '429' => [
        'headTitle' => '429 - Quá nhiều yêu cầu',
        'title' => 'Vui lòng thử lại sau',
        'description' => 'Bạn đã gửi quá nhiều yêu cầu trong thời gian ngắn. Vui lòng đợi khoảng :seconds giây rồi thử lại.',
    ],
    '500' => [
        'headTitle' => '500 - Lỗi hệ thống',
        'title' => 'Đã xảy ra sự cố máy chủ',
        'description' => 'Hệ thống đang gặp sự cố ngoài ý muốn. Vui lòng thử tải lại trang hoặc liên hệ quản trị viên kèm mã truy vết bên dưới.',
    ],
];
