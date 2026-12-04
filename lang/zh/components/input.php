<?php

return [
    'labels' => [
        'email' => '邮箱',
        'password' => '密码',
        'search' => '搜索',
        'rememberMe' => '记住我',
        'forgotPassword' => '忘记密码？',
    ],
    'placeholders' => [
        'email' => '请输入邮箱地址',
        'password' => '请输入密码',
    ],
    'validation' => [
        'emailNotFound' => '未找到该电子邮箱地址。',
        'accountLocked' => '您的账号已被锁定，请在 :minutes 分钟后重试。',
        'passwordIncorrect' => '您输入的密码不正确。',
        'accountInactive' => '您的账号尚未激活，请联系客服支持。',
        'accessDenied' => '您无权访问此资源。',
        'loginFailed' => '登录失败，请重试。',
        'otpNotFound' => '未找到验证码或验证码已过期，请重新获取。',
        'otpExpired' => '验证码已过期，请重新获取。',
        'tooManyAttempts' => '验证码输入错误次数过多，请重新获取。',
        'otpIncorrect' => '您输入的验证码不正确。',
        'verifyOtpBeforeResetPassword' => '重置密码前请先验证验证码。',
        'rateLimited' => '您操作过于频繁，请稍等片刻再试。',
    ],
];
