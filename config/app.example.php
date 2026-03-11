<?php
return [
    'app_name' => 'Event Borrowing System',
    'base_url' => '',
    'db' => [
        'host' => '127.0.0.1',
        'port' => '3306',
        'database' => 'event_borrowing',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
    ],
    'mail' => [
        'enabled' => false,
        'host' => '',
        'port' => 587,
        'username' => '',
        'password' => '',
        'from_email' => '',
        'from_name' => 'Event Borrowing System',
        'secure' => 'tls',
    ],
    'line' => [
        'enabled' => false,
        'channel_access_token' => '',
        'default_to_user_id' => '',
    ],
];
