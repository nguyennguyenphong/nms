<?php

return [
    'common' => [
        'system' => 'Administration system',
        'administrator' => 'Administrator',
        'footer' => '© :year NMS. Long Khanh Temple administration system.',
    ],
    'login' => [
        'title' => 'Sign in',
        'description' => 'Sign in to access the administration system.',
        'email' => 'Email address',
        'email_placeholder' => 'Enter your email address',
        'password' => 'Password',
        'password_placeholder' => 'Enter your password',
        'remember' => 'Remember me',
        'forgot_password' => 'Forgot password?',
        'submit' => 'Sign in',
        'session_expired' => 'Your session expired due to inactivity. Please sign in again.',
        'rate_limited' => 'You are making requests too quickly. Please wait a moment and try again.',
        'validation' => [
            'email_required' => 'The email address is required.',
            'email_invalid' => 'Enter a valid email address.',
            'password_required' => 'The password is required.',
            'password_min' => 'The password must be at least 6 characters.',
        ],
        'errors' => [
            'email_not_found' => 'No account exists with this email address.',
            'account_locked' => 'Your account is temporarily locked after too many failed attempts. Try again in :minutes minutes.',
            'password_incorrect' => 'The password is incorrect.',
            'account_inactive' => 'Your account is locked or inactive.',
            'access_denied' => 'You do not have permission to access the administration system.',
            'login_failed' => 'Sign in failed. Please try again.',
            'generic' => 'Something went wrong. Please try again.',
        ],
        'toast' => [
            'success' => 'Signed in successfully.',
        ],
    ],
    'header' => [
        'open_navigation' => 'Open navigation menu',
        'language' => 'Language',
        'logout' => 'Sign out',
        'logout_success' => 'Signed out successfully.',
    ],
    'navigation' => [
        'workspace' => 'Workspace',
        'overview' => 'Overview',
        'content_management' => 'Content management',
        'news' => 'News',
        'events' => 'Events',
        'retreats' => 'Retreats',
        'converting' => 'Interface migration in progress',
    ],
    'notifications' => [
        'success' => 'Complete',
        'default' => 'Notification',
    ],
];
