<?php

return [
    'permissionName' => '权限名称',
    'permissionNamePlaceholder' => '请输入权限名称（如：文章管理）',
    'resource' => '资源 (Resource)',
    'resourcePlaceholder' => '例如：news, events, users',
    'action' => '操作 (Action)',
    'actionPlaceholder' => '例如：create, read, update, delete',
    'description' => '描述',
    'descriptionPlaceholder' => '请输入该权限的详细说明',
    'isActive' => '启用状态',

    'stats' => [
        'total' => '权限总数',
        'active' => '已启用',
        'inactive' => '已停用',
    ],

    'validation' => [
        'resourceActionUnique' => '该资源与操作的组合已存在。',
        'identifierFormat' => '仅允许小写字母、数字、下划线 (_) 或连字符 (-)。',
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
