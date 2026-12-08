<?php

declare(strict_types=1);

return [
    'name' => 'Đăng ký tài xế Xanh SM',
    'url' => rtrim((string) env('APP_URL', ''), '/'),
    'language' => 'vi',
    'theme_color' => '#00CED3',
    'contact' => [
        'phone' => '',
        'zalo_url' => '',
    ],
    'features' => [
        'support_bubble' => filter_var((string) env('SUPPORT_BUBBLE_ENABLED', 'true'), FILTER_VALIDATE_BOOLEAN),
        'countdown' => true,
        'countdown_seconds' => 28800,
        'countdown_mode' => 'session_preview',
    ],
    'gtm_id' => (string) env('GTM_ID', ''),
    'success_path' => '/dang-ky-thanh-cong',
    'success_zalo_group_url' => trim((string) env('SUCCESS_ZALO_GROUP_URL', '')),
    'success_zalo_platform_url' => trim((string) env('SUCCESS_ZALO_PLATFORM_URL', '')),
];
