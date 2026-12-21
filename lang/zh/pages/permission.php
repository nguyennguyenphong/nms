<?php

return [
    'permissionName' => '权限名称',
    'permissionNamePlaceholder' => '请输入权限名称（如：文章管理）',
    'resource' => '资源 (Resource)',
    'resourcePlaceholder' => '选择资源 (table_name)',
    'action' => '操作 (Action)',
    'actionPlaceholder' => '选择操作',
    'actionOptions' => [
        'create' => 'create - 新增',
        'read' => 'read - 查看',
        'update' => 'update - 更新',
        'delete' => 'delete - 删除',
    ],
    'description' => '描述',
    'descriptionPlaceholder' => '请输入该权限的详细说明',
    'isActive' => '启用状态',
    'alreadyExists' => '已存在',

    'stats' => [
        'total' => '权限总数',
        'active' => '已启用',
        'inactive' => '已停用',
    ],

    'validation' => [
        'resourceActionUnique' => '该资源与操作的组合已存在。',
        'identifierFormat' => '仅允许小写字母、数字、下划线 (_) 或连字符 (-)。',
        'invalidAction' => '操作必须属于标准操作列表（create、read、update、delete）。',
        'invalidResource' => '所选资源不存在或未在 models 中启用。',
    ],

    'messages' => [
        'cannotDeleteAssigned' => '无法删除已分配给角色的权限。请先从角色中移除该权限。',
        'cannotDisableCorePermission' => '核心权限治理项不允许停用或更改资源/操作，以防止系统自锁。',
        'cannotDeleteCorePermission' => '系统核心权限治理项不可删除。',
        'coreProtectedNotice' => '该项属于核心权限治理配置，其资源、操作与启用状态已锁定保护以防止管理权限自锁。',
    ],

    'table' => [
        'index' => '序号',
        'permissionName' => '权限名称',
        'resource' => '资源',
        'action' => '操作',
        'description' => '描述',
        'rolesCount' => '角色数',
        'isActive' => '状态',
        'createdAt' => '创建时间',
        'createdBy' => '创建人',
        'updatedAt' => '更新时间',
        'updatedBy' => '更新人',
        'actions' => '操作',
        'search' => '按权限名称、资源、操作或描述搜索',
        'placeholderSearch' => '请输入权限名称、资源或操作',
        'emptyTitle' => '暂无权限',
        'emptyDescription' => '点击新增按钮添加第一个权限。',
    ],
];
