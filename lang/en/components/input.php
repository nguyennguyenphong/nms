<?php

return [
    'labels' => [
        'name' => 'Name',
        'slug' => 'Slug',
        'description' => 'Description',
        'display_order' => 'Display order',
        'status' => 'Status',
        'email' => 'Email',
        'password' => 'Password',
        'password_confirmation' => 'Confirm password',
        'otp' => 'OTP code',
        'search' => 'Search',
    ],
    'placeholders' => [
        'name' => 'Enter name...',
        'slug' => 'Leave blank to auto-generate from name',
        'description' => 'Enter description...',
        'display_order' => 'Enter order (1 - 9998)',
        'email' => 'Enter email address...',
        'password' => 'Enter password...',
        'otp' => 'Enter OTP code...',
    ],
    'help' => [
        'slug' => 'SEO-friendly URL, auto-generated if left blank.',
        'active' => 'Enable to display on the system.',
    ],
    'validation' => [
        'required' => ':attribute is required.',
        'string' => ':attribute must be a valid string.',
        'integer' => ':attribute must be a valid integer.',
        'boolean' => ':attribute is invalid.',
        'min' => ':attribute must be at least :min characters.',
        'max' => ':attribute must not exceed :max characters.',
        'unique' => ':attribute already exists.',
    ],
];
