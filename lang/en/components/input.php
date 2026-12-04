<?php

return [
    'labels' => [
        'email' => 'Email',
        'password' => 'Password',
        'search' => 'Search',
        'rememberMe' => 'Remember me',
        'forgotPassword' => 'Forgot password?',
    ],
    'placeholders' => [
        'email' => 'Enter email address',
        'password' => 'Enter password',
    ],
    'validation' => [
        'emailNotFound' => 'Email address not found.',
        'accountLocked' => 'Your account is locked. Please try again in :minutes minutes.',
        'passwordIncorrect' => 'The password you entered is incorrect.',
        'accountInactive' => 'Your account is inactive. Please contact support.',
        'accessDenied' => 'You do not have permission to access this resource.',
        'loginFailed' => 'Login failed. Please try again.',
        'otpNotFound' => 'OTP code not found or has expired. Please request a new code.',
        'otpExpired' => 'OTP code has expired. Please request a new code.',
        'tooManyAttempts' => 'You have entered the OTP incorrectly too many times. Please request a new code.',
        'otpIncorrect' => 'The OTP code you entered is incorrect.',
        'verifyOtpBeforeResetPassword' => 'Please verify the OTP code before resetting your password.',
        'rateLimited' => 'You are performing actions too quickly. Please wait a moment and try again.',
    ],
];
