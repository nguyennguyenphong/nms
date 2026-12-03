<?php

return [
    'success' => [
        'created' => '创建 :resource 成功。',
        'updated' => '更新 :resource 成功。',
        'deleted' => '删除 :resource 成功。',
        'saved' => '保存成功。',
    ],
    'error' => [
        'not_found' => '未找到 :resource 或数据已被删除。',
        'concurrency' => '数据已被其他会话更新，请刷新页面后重试。',
        'validation_failed' => '数据无效，请检查后重试。',
        'create_failed' => '创建 :resource 时发生系统错误，请稍后重试。',
        'update_failed' => '更新 :resource 时发生系统错误，请稍后重试。',
        'delete_failed' => '删除 :resource 时发生系统错误，请稍后重试。',
        'load_failed' => '无法加载 :resource 信息。',
    ],
    'warning' => [
        'delete_confirm' => '确定要删除此 :resource 吗？此操作无法撤销。',
        'unsaved_changes' => '您有尚未保存的更改。',
    ],
    'info' => [
        'no_changes' => '没有任何数据变更。',
        'loading' => '正在加载数据...',
    ],
];
