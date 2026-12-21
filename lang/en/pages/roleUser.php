<?php

return [
    'user' => 'User',
    'userPlaceholder' => 'Select a user account',
    'role' => 'Role',
    'rolePlaceholder' => 'Select a role to assign',
    'isActive' => 'Assignment Active',
    'revokeHintTitle' => 'How to revoke permissions',
    'revokeHint' => 'To revoke a user\'s permissions from this role, remove the user from the role (Delete) or turn off "Assignment Active". Do not reassign to another user just to revoke access.',

    'statuses' => [
        'active' => 'Active',
        'revoked' => 'Revoked',
    ],

    'stats' => [
        'total' => 'Total Assignments',
        'active' => 'Active',
        'revoked' => 'Revoked',
    ],

    'validation' => [
        'uniqueAssignment' => 'This user already has the selected role assigned.',
        'inactiveUser' => 'The selected user account is inactive.',
        'inactiveRole' => 'The selected role is inactive.',
    ],

    'messages' => [
        'cannotRevokeLastSuperadmin' => 'Cannot modify, revoke, or delete the last active superadmin assignment in the system.',
        'onlySuperadminCanManageSuperadmin' => 'Only a superadmin account can assign, modify, or revoke the superadmin role.',
        'cannotRevokeOwnActiveRole' => 'Cannot revoke or delete the only active administrative role currently assigned to your own account.',
        'protectedAssignmentNotice' => 'This role assignment protects minimum administrative access and cannot be deactivated or deleted.',
    ],

    'table' => [
        'index' => 'No.',
        'user' => 'User',
        'role' => 'Role',
        'assignedAt' => 'Assigned At',
        'assignedBy' => 'Assigned By',
        'revokedAt' => 'Revoked At',
        'revokedBy' => 'Revoked By',
        'isActive' => 'Status',
        'createdAt' => 'Created At',
        'createdBy' => 'Created By',
        'updatedAt' => 'Updated At',
        'updatedBy' => 'Updated By',
        'actions' => 'Actions',
        'search' => 'Search by username, email, or role name',
        'placeholderSearch' => 'Enter username, email, or role',
        'emptyTitle' => 'No user role assignments found',
        'emptyDescription' => 'Click Create to assign a role to a user.',
    ],
];
