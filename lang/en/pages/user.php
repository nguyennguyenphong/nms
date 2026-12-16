<?php

return [
    'username' => 'Username',
    'usernamePlaceholder' => 'Enter username (minimum 6 characters)',
    'email' => 'Email Address',
    'emailPlaceholder' => 'Enter account email address',
    'phone' => 'Phone Number',
    'phonePlaceholder' => 'Enter 10-digit phone number',
    'password' => 'Password',
    'passwordPlaceholder' => 'Enter password (minimum 6 characters)',
    'passwordUpdatePlaceholder' => 'Leave blank to keep the current password',
    'isActive' => 'Account Active Status',
    'twoFactorEnabled' => 'Two-Factor Authentication (2FA)',
    'lockedUntil' => 'Locked Until',
    'lockedUntilPlaceholder' => 'Select unlock date and time (leave blank if unlocked)',
    'userAvatar' => 'Avatar Image',
    'imageQr' => 'Personal QR Code Image',
    'roles' => 'Roles',
    'lastLoginAt' => 'Last Login At',
    'lastLoginIp' => 'Last Login IP',
    'loginAttempts' => 'Failed Login Attempts',

    'statuses' => [
        'active' => 'Active',
        'inactive' => 'Inactive',
        'locked' => 'Locked',
    ],

    'stats' => [
        'total' => 'Total Accounts',
        'active' => 'Active',
        'inactive' => 'Inactive',
        'locked' => 'Locked',
    ],

    'validation' => [
        'phoneRegex' => 'Phone number must be exactly 10 digits.',
    ],

    'messages' => [
        'cannotDeleteSelf' => 'You cannot delete the currently signed-in account.',
        'cannotLockSelf' => 'You cannot lock or deactivate the currently signed-in account.',
        'lockUpdated' => 'Account lock status updated successfully.',
    ],

    'table' => [
        'index' => 'No.',
        'username' => 'Username',
        'email' => 'Email Address',
        'phone' => 'Phone',
        'roles' => 'Roles',
        'isActive' => 'Status',
        'twoFactorEnabled' => '2FA',
        'lastLoginAt' => 'Last Login',
        'lockedUntil' => 'Locked Until',
        'createdAt' => 'Created At',
        'createdBy' => 'Created By',
        'updatedAt' => 'Updated At',
        'updatedBy' => 'Updated By',
        'actions' => 'Actions',
        'search' => 'Search by username, email, or phone number',
        'placeholderSearch' => 'Enter username, email, or phone number',
        'emptyTitle' => 'No user accounts found',
        'emptyDescription' => 'Click Create to add the first user account.',
    ],
];
