<?php

return [
    'common' => [
        'system' => '管理系统',
        'administrator' => '管理员',
        'footer' => '© :year NMS。隆庆寺管理系统。',
    ],
    'login' => [
        'title' => '登录',
        'description' => '登录以访问管理系统。',
        'email' => '电子邮箱',
        'email_placeholder' => '请输入电子邮箱',
        'password' => '密码',
        'password_placeholder' => '请输入密码',
        'remember' => '记住我',
        'forgot_password' => '忘记密码？',
        'submit' => '登录',
        'session_expired' => '由于长时间未操作，您的会话已过期。请重新登录。',
        'rate_limited' => '操作过于频繁，请稍后再试。',
        'validation' => [
            'email_required' => '请输入电子邮箱。',
            'email_invalid' => '请输入有效的电子邮箱地址。',
            'password_required' => '请输入密码。',
            'password_min' => '密码至少需要 6 个字符。',
        ],
        'errors' => [
            'email_not_found' => '系统中不存在此电子邮箱对应的账户。',
            'account_locked' => '由于多次登录失败，您的账户已暂时锁定。请在 :minutes 分钟后重试。',
            'password_incorrect' => '密码不正确。',
            'account_inactive' => '您的账户已锁定或停用。',
            'access_denied' => '您无权访问管理系统。',
            'login_failed' => '登录失败，请重试。',
            'generic' => '发生错误，请重试。',
        ],
        'toast' => [
            'success' => '登录成功。',
        ],
    ],
    'header' => [
        'open_navigation' => '打开导航菜单',
        'language' => '语言',
        'logout' => '退出登录',
        'logout_success' => '已成功退出登录。',
    ],
    'navigation' => [
        'workspace' => '工作空间',
        'overview' => '概览',
        'content_management' => '内容管理',
        'news' => '新闻',
        'events' => '活动',
        'retreats' => '禅修营',
        'converting' => '界面正在迁移',
    ],
    'notifications' => [
        'success' => '完成',
        'default' => '通知',
    ],
];
