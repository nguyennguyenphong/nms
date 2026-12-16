<?php

return [
    'username' => '用户名',
    'usernamePlaceholder' => '请输入至少6位字符的用户名',
    'email' => '电子邮箱',
    'emailPlaceholder' => '请输入账号电子邮箱',
    'phone' => '联系电话',
    'phonePlaceholder' => '请输入10位数字手机号码',
    'password' => '密码',
    'passwordPlaceholder' => '请输入至少6位字符的密码',
    'passwordUpdatePlaceholder' => '留空则保持原密码不变',
    'isActive' => '账号启用状态',
    'twoFactorEnabled' => '双因素认证 (2FA)',
    'lockedUntil' => '锁定截止时间',
    'lockedUntilPlaceholder' => '选择解锁时间（不锁定请留空）',
    'userAvatar' => '头像图片',
    'imageQr' => '个人二维码图片',
    'roles' => '角色',
    'lastLoginAt' => '最近登录时间',
    'lastLoginIp' => '最近登录 IP',
    'loginAttempts' => '登录失败次数',

    'statuses' => [
        'active' => '启用中',
        'inactive' => '已停用',
        'locked' => '已锁定',
    ],

    'stats' => [
        'total' => '账号总数',
        'active' => '启用中',
        'inactive' => '已停用',
        'locked' => '已锁定',
    ],

    'validation' => [
        'phoneRegex' => '联系电话必须为10位数字。',
    ],

    'messages' => [
        'cannotDeleteSelf' => '无法删除当前登录的账号。',
        'cannotLockSelf' => '无法锁定或停用当前登录的账号。',
        'lockUpdated' => '账号锁定状态更新成功。',
    ],

    'table' => [
        'index' => '序号',
        'username' => '用户名',
        'email' => '电子邮箱',
        'phone' => '联系电话',
        'roles' => '角色',
        'isActive' => '状态',
        'twoFactorEnabled' => '2FA 安全',
        'lastLoginAt' => '最近登录',
        'lockedUntil' => '锁定至',
        'createdAt' => '创建时间',
        'createdBy' => '创建人',
        'updatedAt' => '更新时间',
        'updatedBy' => '更新人',
        'actions' => '操作',
        'search' => '按用户名、电子邮箱或联系电话搜索',
        'placeholderSearch' => '请输入用户名、电子邮箱或联系电话',
        'emptyTitle' => '暂无用户账号',
        'emptyDescription' => '点击新增按钮添加第一个用户账号。',
    ],
];
