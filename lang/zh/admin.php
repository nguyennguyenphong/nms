<?php

return [
    'common' => require __DIR__.'/admin/common.php',
    'login' => require __DIR__.'/admin/login.php',
    'forgot_password' => require __DIR__.'/admin/forgot_password.php',
    'verify_otp' => require __DIR__.'/admin/verify_otp.php',
    'confirm_password' => require __DIR__.'/admin/confirm_password.php',
    'header' => require __DIR__.'/admin/header.php',
    'navigation' => require __DIR__.'/admin/navigation.php',
    'temple_event_categories' => require __DIR__.'/admin/temple_event_categories.php',
    'notifications' => require __DIR__.'/admin/notifications.php',
    'components' => [
        'actions' => require __DIR__.'/components/actions.php',
        'table' => require __DIR__.'/components/table.php',
        'status' => require __DIR__.'/components/status.php',
        'message' => require __DIR__.'/components/message.php',
        'input' => require __DIR__.'/components/input.php',
        'modal' => require __DIR__.'/components/modal.php',
        'stats' => require __DIR__.'/components/stats.php',
        'page' => require __DIR__.'/components/page.php',
    ],
];
