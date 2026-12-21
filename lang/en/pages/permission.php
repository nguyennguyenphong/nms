<?php

return [
    'permissionName' => 'Permission Name',
    'permissionNamePlaceholder' => 'Enter permission name (e.g. Manage News)',
    'resource' => 'Resource',
    'resourcePlaceholder' => 'Select resource (table_name)',
    'action' => 'Action',
    'actionPlaceholder' => 'Select action',
    'actionOptions' => [
        'create' => 'create - Create',
        'read' => 'read - Read',
        'update' => 'update - Update',
        'delete' => 'delete - Delete',
    ],
    'description' => 'Description',
    'descriptionPlaceholder' => 'Enter a detailed description for this permission',
    'isActive' => 'Active Status',

    'alreadyExists' => 'Already exists',

    'stats' => [
        'total' => 'Total Permissions',
        'active' => 'Active',
        'inactive' => 'Inactive',
    ],

    'validation' => [
        'resourceActionUnique' => 'This resource and action combination already exists.',
        'identifierFormat' => 'Only lowercase letters, numbers, underscores (_), or hyphens (-) are allowed.',
        'invalidAction' => 'Action must be one of the standard actions (create, read, update, delete).',
        'invalidResource' => 'The selected resource does not exist or is inactive in models.',
    ],

    'messages' => [
        'cannotDeleteAssigned' => 'Cannot delete a permission that is currently assigned to roles. Please revoke it from roles first.',
        'cannotDisableCorePermission' => 'Core RBAC governance permissions cannot be deactivated or have their resource/action altered to prevent system lockout.',
        'cannotDeleteCorePermission' => 'Core RBAC governance permissions cannot be deleted.',
        'coreProtectedNotice' => 'This is a core authorization governance permission; its resource, action, and active status are locked to prevent administrative lockout.',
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
