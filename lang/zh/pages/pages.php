<?php

return [
    'title' => '页面标题',
    'titlePlaceholder' => '请输入页面标题（如：使用条款）',
    'slug' => '路径标识 (Slug)',
    'slugPlaceholder' => 'terms-of-use',
    'slugSystemLocked' => '系统默认静态页面的路径标识不可更改。',
    'version' => '版本号',
    'versionPlaceholder' => '例如：1.0, 2.0',
    'content' => '页面内容',
    'contentPlaceholder' => '编写静态页面的详细内容...',
    'isActive' => '启用显示',
    'isSystem' => '系统默认页面',
    'systemNoticeTitle' => '受保护的系统静态页面',
    'systemNotice' => '此页面为系统必需的静态页面，路径标识已锁定且不可删除。',
    'cannotDeleteSystem' => '无法删除系统默认静态页面。',

    'badges' => [
        'active' => '已启用',
        'inactive' => '已隐藏',
        'system' => '系统',
        'custom' => '自定义',
    ],

    'stats' => [
        'total' => '页面总数',
        'active' => '已启用页面',
        'system' => '系统页面',
        'custom' => '自定义页面',
    ],

    'filters' => [
        'allStatuses' => '全部状态',
        'allTypes' => '全部分类',
    ],

    'validation' => [
        'slugFormat' => '路径标识仅支持小写字母、数字和连字符 (-)。',
    ],

    'table' => [
        'index' => '序号',
        'title' => '页面标题',
        'slug' => '路径标识',
        'version' => '版本号',
        'isActive' => '状态',
        'isSystem' => '分类',
        'metaTitle' => 'Meta Title',
        'createdAt' => '创建时间',
        'createdBy' => '创建人',
        'updatedAt' => '更新时间',
        'updatedBy' => '更新人',
        'actions' => '操作',
        'search' => '按标题、路径标识、版本号或 Meta Title 搜索',
        'placeholderSearch' => '输入标题、路径标识或版本号',
        'emptyTitle' => '暂无静态页面',
        'emptyDescription' => '点击新增按钮创建新的静态页面。',
    ],
];
