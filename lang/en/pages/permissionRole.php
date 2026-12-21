<?php

return [
    'role' => 'Role',
    'rolePlaceholder' => 'Select a role',
    'permission' => 'Permission',
    'permissionPlaceholder' => 'Select a permission to assign',
    'isActive' => 'Active Status',
    'alreadyAssigned' => 'Already assigned to this role',
    'revokeHintTitle' => 'How to revoke a role permission',
    'revokeHint' => 'To revoke a permission from a role, delete the assignment (Delete) or turn off "Active Status". Do not reassign to another role or permission just to revoke access.',

    'stats' => [
        'total' => 'Total Role Permissions',
        'active' => 'Active',
        'inactive' => 'Inactive',
    ],

    'validation' => [
        'uniqueAssignment' => 'This role already has the selected permission assigned.',
        'uniqueResourceAction' => 'This role already has a permission with the same resource and action.',
    ],

    'messages' => [
        'onlySuperadminCanManageSuperadmin' => 'Only a superadmin account can assign, modify, or revoke permissions for the superadmin role.',
        'cannotRevokeOwnManagementPermission' => 'Cannot deactivate or remove a core RBAC governance permission required by superadmin or your own active account.',
        'protectedPermissionNotice' => 'This assignment protects core RBAC governance access and cannot be deactivated or deleted to prevent self-lockout.',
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
