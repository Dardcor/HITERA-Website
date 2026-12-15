<?php

return [
    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],
    'resend' => [
        'key' => env('RESEND_KEY'),
    ],
    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],
    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],
    // Webhook Discord HITERA (opsional, server-side). Versi Next.js mengirimnya
    // dari browser (NEXT_PUBLIC_*); di Laravel URL tidak terekspos ke client.
    'discord' => [
        'transaksi' => env('DISCORD_WEBHOOK_TRANSAKSI'),
        'kesehatan' => env('DISCORD_WEBHOOK_KESEHATAN'),
        'tugas' => env('DISCORD_WEBHOOK_TUGAS'),
        'settings' => env('DISCORD_WEBHOOK_SETTINGS'),
    ],
];
