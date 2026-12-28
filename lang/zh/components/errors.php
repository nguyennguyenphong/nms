<?php

return [
    'boundaryTitle' => '加载内容时发生错误',
    'actions' => [
        'goBack' => '返回',
        'goHome' => '返回首页',
        'goDashboard' => '返回控制台',
        'login' => '登录',
        'retry' => '重试',
        'retryIn' => ':seconds 秒后重试',
        'reload' => '刷新页面',
    ],
    'labels' => [
        'errorCode' => '错误代码 :code',
        'requestId' => '请求追踪 ID',
        'allowedMethods' => '支持的方法',
    ],
    '401' => [
        'headTitle' => '401 - 未授权',
        'title' => '需要身份验证',
        'description' => '您需要登录才能访问此资源，或您的会话已过期。',
    ],
    '403' => [
        'headTitle' => '403 - 禁止访问',
        'title' => '拒绝访问',
        'description' => '您没有权限执行此操作或访问此页面。',
    ],
    '404' => [
        'headTitle' => '404 - 页面未找到',
        'title' => '未找到请求的页面',
        'description' => '您访问的页面不存在、已被移动或已被删除。',
    ],
    '405' => [
        'headTitle' => '405 - 方法不被允许',
        'title' => '请求方法不受支持',
        'description' => '当前请求路径不支持所使用的 HTTP 方法。',
    ],
    '429' => [
        'headTitle' => '429 - 请求过多',
        'title' => '请稍后再试',
        'description' => '您在短时间内发送了过多请求。请等待约 :seconds 秒后再试。',
    ],
    '500' => [
        'headTitle' => '500 - 服务器错误',
        'title' => '服务器内部错误',
        'description' => '服务器发生意外错误。请刷新页面，或携带下方的请求追踪 ID 联系管理员。',
    ],
];
