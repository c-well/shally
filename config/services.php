<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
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

    'youtube' => [
        'channel_id' => env('YOUTUBE_CHANNEL_ID'),
    ],

    // Eagle forwards church text replies here (reply YES to approve a sermon).
    'peace' => [
        'sms_key' => env('PEACE_SMS_KEY'),
    ],

    'anthropic' => [
        'key' => env('ANTHROPIC_API_KEY'),
    ],

    'vapid' => [
        'public' => env('VAPID_PUBLIC'),
        'private' => env('VAPID_PRIVATE'),
        'subject' => env('VAPID_SUBJECT', 'mailto:contact@thechurchofpeace.org'),
    ],
    'twilio' => [
        'sid' => env('TWILIO_SID'),
        'token' => env('TWILIO_TOKEN'),
        'from' => env('TWILIO_FROM'),
        // API Key auth (preferred): revocable on its own without taking down
        // every other project sharing this Twilio account.
        'key_sid' => env('TWILIO_KEY_SID'),
        'key_secret' => env('TWILIO_KEY_SECRET'),
    ],

];
