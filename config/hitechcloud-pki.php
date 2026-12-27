<?php

// HiTechCloud Private PKI — Public Repository: configuration of hitechcloud/pki-laravel.
// Publish with: php artisan vendor:publish --tag=hitechcloud-pki-config

return [
    // API base URL; empty uses the SDK default (https://pki-repo.hitechcloud.vn).
    'base_url' => env('HITECHCLOUD_PKI_URL'),

    // Request timeout (seconds) and retry policy.
    'timeout' => (float) env('HITECHCLOUD_PKI_TIMEOUT', 30),
    'max_retries' => (int) env('HITECHCLOUD_PKI_MAX_RETRIES', 3),
    'max_retry_delay' => (float) env('HITECHCLOUD_PKI_MAX_RETRY_DELAY', 30),

    // Extra headers sent with every request.
    'headers' => [],
];
