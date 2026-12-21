<?php

return [
    'roleName' => 'Role Name',
    'roleNamePlaceholder' => 'Enter role name (e.g. editor, moderator)',
    'description' => 'Description',
    'descriptionPlaceholder' => 'Enter a brief description of the role scope',
    'isActive' => 'Active Status',
    'isSystem' => 'System Role',
    'systemBadge' => 'System',

    'stats' => [
        'total' => 'Total Roles',
        'active' => 'Active',
        'inactive' => 'Inactive',
        'system' => 'System Roles',
    ],

    'messages' => [
        'cannotDeleteSystem' => 'Protected system roles cannot be deleted.',
        'cannotModifySystem' => 'Protected system roles cannot be renamed or deactivated.',
        'cannotDeleteAssigned' => 'Cannot delete a role that is currently assigned to active users. Please revoke it from users first.',
        'onlySuperadminCanManageSuperadmin' => 'Only a superadmin account can modify the superadmin role.',
        'cannotDeactivateOwnRole' => 'Cannot deactivate the only active role assigned to your own account to prevent self-lockout.',
    ],

    'table' => [
        'index' => 'No.',
        'roleName' => 'Role Name',
        'description' => 'Description',
        'usersCount' => 'Users',
        'permissionsCount' => 'Permissions',
        'isActive' => 'Status',
        'createdAt' => 'Created At',
        'createdBy' => 'Created By',
        'updatedAt' => 'Updated At',
        'updatedBy' => 'Updated By',
        'actions' => 'Actions',
        'search' => 'Search by role name or description',
        'placeholderSearch' => 'Enter role name or description',
        'emptyTitle' => 'No roles found',
        'emptyDescription' => 'Click Create to add the first role.',
    ],
];
