<?php

return [
    'facebook' => [
        'url' => env('SOCIAL_FACEBOOK_URL', '#'),
        'icon' => 'fab fa-facebook-f',
        'title' => 'Facebook',
        'enabled' => env('SOCIAL_FACEBOOK_ENABLED', true),
    ],
    
    'instagram' => [
        'url' => env('SOCIAL_INSTAGRAM_URL', '#'),
        'icon' => 'fab fa-instagram',
        'title' => 'Instagram',
        'enabled' => env('SOCIAL_INSTAGRAM_ENABLED', true),
    ],
    
    'whatsapp' => [
        'url' => env('SOCIAL_WHATSAPP_URL', '#'),
        'icon' => 'fab fa-whatsapp',
        'title' => 'WhatsApp',
        'enabled' => env('SOCIAL_WHATSAPP_ENABLED', true),
    ],
    
    'tiktok' => [
        'url' => env('SOCIAL_TIKTOK_URL', '#'),
        'icon' => 'fab fa-tiktok',
        'title' => 'TikTok',
        'enabled' => env('SOCIAL_TIKTOK_ENABLED', true),
    ],
    
    'youtube' => [
        'url' => env('SOCIAL_YOUTUBE_URL', '#'),
        'icon' => 'fab fa-youtube',
        'title' => 'YouTube',
        'enabled' => env('SOCIAL_YOUTUBE_ENABLED', false),
    ],
    
    'twitter' => [
        'url' => env('SOCIAL_TWITTER_URL', '#'),
        'icon' => 'fab fa-twitter',
        'title' => 'Twitter',
        'enabled' => env('SOCIAL_TWITTER_ENABLED', false),
    ],
];
