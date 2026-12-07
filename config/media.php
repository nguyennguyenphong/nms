<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Base Path for Media Storage
    |--------------------------------------------------------------------------
    | This option defines the base path where all media files will be stored.
    | You can customize this path as per your application's requirements.
    |
    */
    'base_path' => env('MEDIA_BASE_PATH', 'media'),

    /*
    |--------------------------------------------------------------------------
    | Media Types Configuration
    |--------------------------------------------------------------------------
    | Here you may configure the settings for different media types such as
    | images, avatars, documents, and videos. Each media type has its own set
    | of constraints including maximum file size, allowed MIME types, and
    | storage paths.
    |
    */

    'image' => [
        'max_files' => env('MEDIA_IMAGE_MAX_FILES', 15),
        'max_size' => env('MEDIA_IMAGE_MAX_SIZE', 10240),
        'path' => env('MEDIA_IMAGE_PATH', 'images'),
        'mimes' => ['jpg', 'jpeg', 'png', 'webp'],
        'mime_types' => ['image/jpeg', 'image/png', 'image/webp'],
    ],

    'avatar' => [
        'max_files' => env('MEDIA_AVATAR_MAX_FILES', 1),
        'max_size' => env('MEDIA_AVATAR_MAX_SIZE', 2048),
        'path' => env('MEDIA_AVATAR_PATH', 'avatars'),
        'mimes' => ['jpg', 'jpeg', 'png', 'webp'],
        'mime_types' => ['image/jpeg', 'image/png', 'image/webp'],
    ],

    'document' => [
        'max_files' => env('MEDIA_DOCUMENT_MAX_FILES', 3),
        'max_size' => env('MEDIA_DOCUMENT_MAX_SIZE', 20480),
        'path' => env('MEDIA_DOCUMENT_PATH', 'documents'),
        'mimes' => ['pdf', 'doc', 'docx'],
        'mime_types' => [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ],
    ],

    'video' => [
        'max_files' => env('MEDIA_VIDEO_MAX_FILES', 1),
        'max_size' => env('MEDIA_VIDEO_MAX_SIZE', 102400),
        'path' => env('MEDIA_VIDEO_PATH', 'videos'),
        'mimes' => ['mp4', 'mov', 'webm', 'ogg'],
        'mime_types' => ['video/mp4', 'video/quicktime', 'video/webm', 'video/ogg'],
    ],

    'audio' => [
        'max_files' => env('MEDIA_AUDIO_MAX_FILES', 2),
        'max_size' => env('MEDIA_AUDIO_MAX_SIZE', 30720),
        'path' => env('MEDIA_AUDIO_PATH', 'audios'),
        'mimes' => ['mp3', 'wav', 'ogg', 'm4a', 'aac', 'webm'],
        'mime_types' => ['audio/mpeg', 'audio/mp3', 'audio/wav', 'audio/ogg', 'audio/mp4', 'audio/aac', 'audio/webm'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Security Settings
    |--------------------------------------------------------------------------
    | These settings help enhance the security of media uploads by blocking
    | potentially harmful files. You can enable or disable checks for base64
    | encoded files, fake images, and executable files.
    |
    */

    'security' => [
        'block_base64' => env('MEDIA_BLOCK_BASE64', true),
        'scan_fake_image' => env('MEDIA_SCAN_FAKE_IMAGE', true),
        'block_executable' => env('MEDIA_BLOCK_EXECUTABLE', true),
    ],
];
