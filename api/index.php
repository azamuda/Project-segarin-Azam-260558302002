<?php

if (function_exists('header_remove')) {
    header_remove('X-Powered-By');
}

/**
 * Entrypoint serverless Vercel untuk meneruskan request ke Laravel public/index.php.
 * Memastikan direktori storage sementara di /tmp tersedia sebelum aplikasi boot.
 */
$storageDirectories = [
    '/tmp/storage',
    '/tmp/storage/app',
    '/tmp/storage/app/private',
    '/tmp/storage/app/public',
    '/tmp/storage/framework',
    '/tmp/storage/framework/cache',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/framework/views',
    '/tmp/storage/logs',
];

foreach ($storageDirectories as $directory) {
    if (! is_dir($directory)) {
        mkdir($directory, 0755, true);
    }
}

require __DIR__.'/../public/index.php';
