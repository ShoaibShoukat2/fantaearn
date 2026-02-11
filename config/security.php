<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Security Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains security-related configuration options for the
    | application including rate limiting, file upload restrictions, etc.
    |
    */

    'rate_limiting' => [
        'login_attempts' => [
            'max_attempts' => 5,
            'decay_minutes' => 15,
        ],
        'password_reset' => [
            'max_attempts' => 3,
            'decay_minutes' => 60,
        ],
        'api_requests' => [
            'max_attempts' => 60,
            'decay_minutes' => 1,
        ],
    ],

    'file_upload' => [
        'max_size' => 5120, // 5MB in KB
        'allowed_extensions' => ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx'],
        'forbidden_extensions' => ['php', 'js', 'html', 'htm', 'exe', 'bat', 'cmd'],
    ],

    'password_policy' => [
        'min_length' => 8,
        'require_uppercase' => true,
        'require_lowercase' => true,
        'require_numbers' => true,
        'require_symbols' => false,
    ],

    'session_security' => [
        'regenerate_on_login' => true,
        'timeout_minutes' => 120,
        'concurrent_sessions' => 1,
    ],

    'audit_logging' => [
        'enabled' => true,
        'log_failed_logins' => true,
        'log_admin_actions' => true,
        'log_file_operations' => true,
        'retention_days' => 90,
    ],
];