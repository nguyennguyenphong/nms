<?php

return [
    'permissionName' => 'Permission Name',
    'permissionNamePlaceholder' => 'Enter permission name (e.g. Manage News)',
    'resource' => 'Resource',
    'resourcePlaceholder' => 'e.g. news, events, users',
    'action' => 'Action',
    'actionPlaceholder' => 'e.g. create, read, update, delete',
    'description' => 'Description',
    'descriptionPlaceholder' => 'Enter a detailed description for this permission',
    'isActive' => 'Active Status',

    'stats' => [
        'total' => 'Total Permissions',
        'active' => 'Active',
        'inactive' => 'Inactive',
    ],

    'validation' => [
        'resourceActionUnique' => 'This resource and action combination already exists.',
        'identifierFormat' => 'Only lowercase letters, numbers, underscores (_), or hyphens (-) are allowed.',
    ],

    'table' => [
        'index' => 'No.',
        'permissionName' => 'Permission Name',
        'resource' => 'Resource',
        'action' => 'Action',
        'description' => 'Description',
        'rolesCount' => 'Roles',
        'isActive' => 'Status',
        'createdAt' => 'Created At',
        'createdBy' => 'Created By',
        'updatedAt' => 'Updated At',
        'updatedBy' => 'Updated By',
        'actions' => 'Actions',
        'search' => 'Search by permission name, resource, action, or description',
        'placeholderSearch' => 'Enter permission name, resource, or action',
        'emptyTitle' => 'No permissions found',
        'emptyDescription' => 'Click Create to add the first permission.',
    ],
];
