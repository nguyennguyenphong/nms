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
    | Image Processing Presets
    |--------------------------------------------------------------------------
    | Unified resize & adaptive compression profiles for all uploaded images.
    | Every uploaded image is renamed to Str::random(40).<ext>, stored under
    | Y/m/d/, strictly validated, and re-encoded (stripping EXIF metadata).
    |
    */

    'presets' => [
        // 3.1 Thumbnail (16:9): standard 640x360, high-res 960x540, target 50-150 KB
        'thumbnail' => [
            'mode' => 'cover',
            'width' => 640,
            'height' => 360,
            'target_min_kb' => 50,
            'target_max_kb' => 150,
            'variants' => [
                'high' => ['mode' => 'cover', 'width' => 960, 'height' => 540, 'target_max_kb' => 150],
            ],
        ],

        // 3.2 Banner (3:1): standard 1920x640, smaller 1200x400, target 150-350 KB
        'banner' => [
            'mode' => 'cover',
            'width' => 1920,
            'height' => 640,
            'target_min_kb' => 150,
            'target_max_kb' => 350,
            'variants' => [
                'small' => ['mode' => 'cover', 'width' => 1200, 'height' => 400, 'target_max_kb' => 250],
            ],
        ],

        // 3.3 Avatar (1:1): standard 512x512, smaller 256x256 & 128x128, target 20-80 KB
        'avatar' => [
            'mode' => 'cover',
            'width' => 512,
            'height' => 512,
            'target_min_kb' => 20,
            'target_max_kb' => 80,
            'variants' => [
                'md' => ['mode' => 'cover', 'width' => 256, 'height' => 256, 'target_max_kb' => 50],
                'sm' => ['mode' => 'cover', 'width' => 128, 'height' => 128, 'target_max_kb' => 30],
            ],
        ],

        // 3.4 Article Images (16:9 or original ratio): recommended 1600x900, max width 1920, target 100-300 KB
        'article' => [
            'mode' => 'scale_down',
            'width' => 1920,
            'height' => null,
            'recommended_width' => 1600,
            'recommended_height' => 900,
            'target_min_kb' => 100,
            'target_max_kb' => 300,
            'variants' => [],
        ],

        // 3.5 Open Graph (1.91:1): standard 1200x630, target 100-300 KB
        'og' => [
            'mode' => 'cover',
            'width' => 1200,
            'height' => 630,
            'target_min_kb' => 100,
            'target_max_kb' => 300,
            'variants' => [],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Security Settings
    |--------------------------------------------------------------------------
    | Strict validation, anti-decompression-bomb dimension caps, EXIF stripping
    | via re-encoding, and executable/base64 blocking.
    |
    */

    'security' => [
        'block_base64' => env('MEDIA_BLOCK_BASE64', true),
        'scan_fake_image' => env('MEDIA_SCAN_FAKE_IMAGE', true),
        'block_executable' => env('MEDIA_BLOCK_EXECUTABLE', true),
        'max_width' => (int) env('MEDIA_IMAGE_MAX_WIDTH', 8000),
        'max_height' => (int) env('MEDIA_IMAGE_MAX_HEIGHT', 8000),
        'max_pixels' => (int) env('MEDIA_IMAGE_MAX_PIXELS', 40000000),
        'output_format' => env('MEDIA_IMAGE_OUTPUT_FORMAT', 'webp'),
        'quality_default' => (int) env('MEDIA_IMAGE_QUALITY_DEFAULT', 82),
        'quality_min' => (int) env('MEDIA_IMAGE_QUALITY_MIN', 55),
        'quality_max' => (int) env('MEDIA_IMAGE_QUALITY_MAX', 90),
    ],
];
