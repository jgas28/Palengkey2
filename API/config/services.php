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

    // Google sign-in: ID tokens are accepted only when issued for one of these
    // OAuth client IDs (web, Android, iOS — Google Cloud Console > Credentials).
    'google' => [
        'client_ids' => array_values(array_filter([
            env('GOOGLE_CLIENT_ID'),
            env('GOOGLE_ANDROID_CLIENT_ID'),
            env('GOOGLE_IOS_CLIENT_ID'),
        ])),
    ],

    // PH SMS gateway for OTP codes and admin SMS blasts.
    'semaphore' => [
        'api_key' => env('SEMAPHORE_API_KEY'),
        // Approved sender name (max 11 chars); Semaphore's default when empty.
        'sender_name' => env('SEMAPHORE_SENDERNAME'),
    ],

    // Read through config() so the keys survive `php artisan config:cache`
    // (env() returns null outside config files once the config is cached).
    'paymongo' => [
        'secret_key' => env('PAYMONGO_SECRET_KEY'),
        'public_key' => env('PAYMONGO_PUBLIC_KEY'),
        // Dashboard > Developers > Webhooks: the whsk_... secret of the webhook.
        'webhook_secret' => env('PAYMONGO_WEBHOOK_SECRET'),
    ],

    // Push notifications. CREDENTIALS is the path to the service account JSON,
    // kept outside the project. WEB_URL is where browser notifications link to.
    'firebase' => [
        'project_id' => env('FIREBASE_PROJECT_ID'),
        'credentials' => env('FIREBASE_CREDENTIALS'),
        'web_url' => env('FRONTEND_URL', 'https://palengkey.com'),
    ],

    // Rider app: reject token-less /rider requests. Off until every rider has
    // the updated APK; then set RIDER_API_AUTH_ENFORCED=true and config:cache.
    'rider_api' => [
        'enforce' => env('RIDER_API_AUTH_ENFORCED', false),
    ],

    // Review/demo account for App Store / Play review, where the tester can't
    // receive the real OTP. Set REVIEW_OTP_EMAIL to let that one account log in
    // with no OTP step at all (the token is issued straight from /login).
    // REVIEW_OTP_CODE is optional: if set, that fixed code also works on the OTP
    // screen as a fallback. Off unless the email is set; only this exact email
    // is affected. Leave both unset in production once review is done, then run
    // config:cache. The CODE, if used, is a secret.
    'review_account' => [
        'email' => env('REVIEW_OTP_EMAIL'),
        'code' => env('REVIEW_OTP_CODE'),
    ],

];
