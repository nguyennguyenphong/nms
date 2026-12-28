<?php

return [
    'boundaryTitle' => 'Failed to load content',
    'actions' => [
        'goBack' => 'Go Back',
        'goHome' => 'Go Home',
        'goDashboard' => 'Go to Dashboard',
        'login' => 'Sign In',
        'retry' => 'Try Again',
        'retryIn' => 'Retry in :seconds s',
        'reload' => 'Reload Page',
    ],
    'labels' => [
        'errorCode' => 'Error :code',
        'requestId' => 'Request ID',
        'allowedMethods' => 'Allowed methods',
    ],
    '401' => [
        'headTitle' => '401 - Unauthorized',
        'title' => 'Authentication Required',
        'description' => 'You need to sign in to access this resource or your session has expired.',
    ],
    '403' => [
        'headTitle' => '403 - Forbidden',
        'title' => 'Access Denied',
        'description' => 'You do not have permission to perform this action or view this page.',
    ],
    '404' => [
        'headTitle' => '404 - Page Not Found',
        'title' => 'Page Not Found',
        'description' => 'The page you are looking for does not exist, has been moved, or was deleted.',
    ],
    '405' => [
        'headTitle' => '405 - Method Not Allowed',
        'title' => 'Method Not Allowed',
        'description' => 'The HTTP method used is not supported for this endpoint.',
    ],
    '429' => [
        'headTitle' => '429 - Too Many Requests',
        'title' => 'Please Try Again Later',
        'description' => 'You have sent too many requests in a short period. Please wait about :seconds seconds and try again.',
    ],
    '500' => [
        'headTitle' => '500 - Server Error',
        'title' => 'Internal Server Error',
        'description' => 'An unexpected error occurred on the server. Please reload the page or contact support with the request ID below.',
    ],
];
