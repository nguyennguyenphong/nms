<?php

return [
    'title' => 'Page Title',
    'titlePlaceholder' => 'Enter page title (e.g. Terms of Use)',
    'slug' => 'Slug',
    'slugPlaceholder' => 'terms-of-use',
    'slugSystemLocked' => 'System static pages have a locked canonical slug.',
    'version' => 'Version',
    'versionPlaceholder' => 'e.g. 1.0, 2.0',
    'content' => 'Page Content',
    'contentPlaceholder' => 'Write the detailed static page content...',
    'isActive' => 'Active',
    'isSystem' => 'System Page',
    'systemNoticeTitle' => 'Protected System Static Page',
    'systemNotice' => 'This is a required system static page. Its slug is locked and it cannot be deleted.',
    'cannotDeleteSystem' => 'System static pages cannot be deleted.',

    'badges' => [
        'active' => 'Active',
        'inactive' => 'Hidden',
        'system' => 'System',
        'custom' => 'Custom',
    ],

    'stats' => [
        'total' => 'Total Pages',
        'active' => 'Active Pages',
        'system' => 'System Pages',
        'custom' => 'Custom Pages',
    ],

    'filters' => [
        'allStatuses' => 'All statuses',
        'allTypes' => 'All types',
    ],

    'validation' => [
        'slugFormat' => 'Slug may only contain lowercase letters, numbers, and hyphens (-).',
    ],

    'table' => [
        'index' => 'No.',
        'title' => 'Page Title',
        'slug' => 'Slug',
        'version' => 'Version',
        'isActive' => 'Status',
        'isSystem' => 'Type',
        'metaTitle' => 'Meta Title',
        'createdAt' => 'Created At',
        'createdBy' => 'Created By',
        'updatedAt' => 'Updated At',
        'updatedBy' => 'Updated By',
        'actions' => 'Actions',
        'search' => 'Search by title, slug, version, or meta title',
        'placeholderSearch' => 'Enter title, slug, or version',
        'emptyTitle' => 'No static pages found',
        'emptyDescription' => 'Click Create to add a new static page.',
    ],
];
