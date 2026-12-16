<?php

return [
    'role' => 'Role',
    'rolePlaceholder' => 'Select a role',
    'permission' => 'Permission',
    'permissionPlaceholder' => 'Select a permission to assign',
    'isActive' => 'Active Status',

    'stats' => [
        'total' => 'Total Role Permissions',
        'active' => 'Active',
        'inactive' => 'Inactive',
    ],

    'validation' => [
        'uniqueAssignment' => 'This role already has the selected permission assigned.',
    ],

    'table' => [
        'index' => 'No.',
        'role' => 'Role',
        'permission' => 'Permission',
        'isActive' => 'Status',
        'createdAt' => 'Created At',
        'createdBy' => 'Created By',
        'updatedAt' => 'Updated At',
        'updatedBy' => 'Updated By',
        'actions' => 'Actions',
        'search' => 'Search by role name, permission name, resource, or action',
        'placeholderSearch' => 'Enter role or permission',
        'emptyTitle' => 'No role permission assignments found',
        'emptyDescription' => 'Click Create to assign a permission to a role.',
    ],
];
