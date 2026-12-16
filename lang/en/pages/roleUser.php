<?php

return [
    'user' => 'User',
    'userPlaceholder' => 'Select a user account',
    'role' => 'Role',
    'rolePlaceholder' => 'Select a role to assign',
    'isActive' => 'Assignment Active',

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
    ],

    'messages' => [
        'cannotRevokeLastSuperadmin' => 'Cannot modify, revoke, or delete the last active superadmin assignment in the system.',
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
