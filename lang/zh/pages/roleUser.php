<?php

return [
    'user' => '用户',
    'userPlaceholder' => '选择用户账号',
    'role' => '角色',
    'rolePlaceholder' => '选择要分配的角色',
    'isActive' => '分配有效',
    'revokeHintTitle' => '撤销权限注意事项',
    'revokeHint' => '要撤销用户的角色权限，请从角色中删除该用户（点击删除按钮）或关闭“分配有效”。如果只是想撤销权限，请不要切换到其他账号。',

    'statuses' => [
        'active' => '生效中',
        'revoked' => '已撤销',
    ],

    'stats' => [
        'total' => '分配总数',
        'active' => '生效中',
        'revoked' => '已撤销',
    ],

    'validation' => [
        'uniqueAssignment' => '该用户已分配此角色。',
        'inactiveUser' => '所选用户账号已停用。',
        'inactiveRole' => '所选角色已停用。',
    ],

    'messages' => [
        'cannotRevokeLastSuperadmin' => '无法修改、撤销或删除系统中最后一个生效的超级管理员（superadmin）角色分配。',
        'onlySuperadminCanManageSuperadmin' => '只有超级管理员（superadmin）账号才能分配、修改或撤销超级管理员角色。',
        'cannotRevokeOwnActiveRole' => '无法撤销或删除您当前账号唯一生效的管理角色。',
        'protectedAssignmentNotice' => '该角色分配用于保障系统或当前账号的最低管理权限，不可停用或删除。',
    ],

    'table' => [
        'index' => '序号',
        'user' => '用户',
        'role' => '角色',
        'assignedAt' => '分配时间',
        'assignedBy' => '分配人',
        'revokedAt' => '撤销时间',
        'revokedBy' => '撤销人',
        'isActive' => '状态',
        'createdAt' => '创建时间',
        'createdBy' => '创建人',
        'updatedAt' => '更新时间',
        'updatedBy' => '更新人',
        'actions' => '操作',
        'search' => '按用户名、电子邮箱或角色名称搜索',
        'placeholderSearch' => '请输入用户名、邮箱或角色',
        'emptyTitle' => '暂无用户角色分配记录',
        'emptyDescription' => '点击新增按钮为用户分配角色。',
    ],
];
