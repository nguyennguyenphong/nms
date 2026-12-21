<?php

return [
    'roleName' => '角色名称',
    'roleNamePlaceholder' => '请输入角色名称（如 editor, moderator）',
    'description' => '描述',
    'descriptionPlaceholder' => '请输入角色权限范围的简要说明',
    'isActive' => '启用状态',
    'isSystem' => '系统角色',
    'systemBadge' => '系统',

    'stats' => [
        'total' => '角色总数',
        'active' => '已启用',
        'inactive' => '已停用',
        'system' => '系统角色',
    ],

    'messages' => [
        'cannotDeleteSystem' => '受保护的系统角色不可删除。',
        'cannotModifySystem' => '受保护的系统角色不可重命名或停用。',
        'cannotDeleteAssigned' => '无法删除已分配给生效用户的角色。请先从用户中撤销该角色。',
        'onlySuperadminCanManageSuperadmin' => '仅超级管理员（superadmin）账号可修改 superadmin 角色。',
        'cannotDeactivateOwnRole' => '无法停用您当前账号唯一生效的角色，以防止权限自锁。',
    ],

    'table' => [
        'index' => '序号',
        'roleName' => '角色名称',
        'description' => '描述',
        'usersCount' => '用户数',
        'permissionsCount' => '权限数',
        'isActive' => '状态',
        'createdAt' => '创建时间',
        'createdBy' => '创建人',
        'updatedAt' => '更新时间',
        'updatedBy' => '更新人',
        'actions' => '操作',
        'search' => '按角色名称或描述搜索',
        'placeholderSearch' => '请输入角色名称或描述',
        'emptyTitle' => '暂无角色',
        'emptyDescription' => '点击新增按钮添加第一个角色。',
    ],
];
