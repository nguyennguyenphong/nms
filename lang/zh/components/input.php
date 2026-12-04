<?php

return [
    'labels' => [
        'name' => '名称',
        'slug' => '别名 (Slug)',
        'description' => '描述',
        'display_order' => '显示顺序',
        'status' => '状态',
        'email' => '邮箱',
        'password' => '密码',
        'password_confirmation' => '确认密码',
        'otp' => '验证码',
        'search' => '搜索',
    ],
    'placeholders' => [
        'name' => '请输入名称...',
        'slug' => '留空将根据名称自动生成',
        'description' => '请输入详细描述...',
        'display_order' => '请输入顺序 (1 - 9998)',
        'email' => '请输入邮箱地址...',
        'password' => '请输入密码...',
        'otp' => '请输入验证码...',
    ],
    'help' => [
        'slug' => 'SEO 友好链接，留空将自动生成。',
        'active' => '开启以在系统中显示。',
    ],
    'validation' => [
        'required' => ':attribute 不能为空。',
        'string' => ':attribute 必须是有效的字符串。',
        'integer' => ':attribute 必须是有效的整数。',
        'boolean' => ':attribute 无效。',
        'min' => ':attribute 至少需要 :min 个字符。',
        'max' => ':attribute 不能超过 :max 个字符。',
        'unique' => ':attribute 已存在。',
    ],
];
