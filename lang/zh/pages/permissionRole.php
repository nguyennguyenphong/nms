<?php

return [
    'role' => '角色',
    'rolePlaceholder' => '选择角色',
    'permission' => '权限',
    'permissionPlaceholder' => '选择要分配的权限',
    'isActive' => '启用状态',
    'alreadyAssigned' => '已分配给该角色',
    'revokeHintTitle' => '撤销角色权限说明',
    'revokeHint' => '要撤销角色的权限，请删除该权限分配记录（点击删除按钮）或关闭“启用状态”。如果只是想撤销权限，请不要直接更换为其他角色或权限。',

    'stats' => [
        'total' => '角色权限总数',
        'active' => '已启用',
        'inactive' => '已停用',
    ],

    'validation' => [
        'uniqueAssignment' => '该角色已分配此权限。',
        'uniqueResourceAction' => '该角色已拥有相同资源与操作的权限。',
    ],

    'messages' => [
        'onlySuperadminCanManageSuperadmin' => '只有超级管理员（superadmin）账号才能分配、修改或撤销超级管理员角色的权限。',
        'cannotRevokeOwnManagementPermission' => '无法停用或删除 superadmin 或您当前账号所依赖的核心权限治理项。',
        'protectedPermissionNotice' => '该授权用于保护核心权限治理访问，不可停用或删除以防止权限自锁。',
    ],

    'table' => [
        'index' => '序号',
        'role' => '角色',
        'permission' => '权限',
        'isActive' => '状态',
        'createdAt' => '创建时间',
        'createdBy' => '创建人',
        'updatedAt' => '更新时间',
        'updatedBy' => '更新人',
        'actions' => '操作',
        'search' => '按角色名称、权限名称、资源或操作搜索',
        'placeholderSearch' => '请输入角色或权限',
        'emptyTitle' => '暂无角色权限分配记录',
        'emptyDescription' => '点击新增按钮为角色分配权限。',
    ],
];
