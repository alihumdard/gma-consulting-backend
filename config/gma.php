<?php

return [
    // Next.js website, used for CORS and on-demand revalidation.
    'frontend_url' => env('FRONTEND_URL', 'http://localhost:3020'),
    'revalidate_secret' => env('REVALIDATE_SECRET'),

    // Inbox that receives quote requests and contact messages.
    'notification_email' => env('GMA_NOTIFICATION_EMAIL'),

    'locales' => ['fr', 'en'],
    'default_locale' => 'fr',
];
