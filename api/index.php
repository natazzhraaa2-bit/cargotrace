<?php

// Ensure writable temp directories exist for Vercel serverless runtime
$tmpDirs = [
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
    '/tmp/bootstrap/cache',
];
foreach ($tmpDirs as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

// Auto-detect system CA bundle for TiDB Cloud TLS if not explicitly set
if (!getenv('MYSQL_ATTR_SSL_CA')) {
    foreach (['/etc/ssl/certs/ca-certificates.crt', '/etc/pki/tls/certs/ca-bundle.crt', '/etc/ssl/certs/ca-bundle.crt'] as $caPath) {
        if (file_exists($caPath)) {
            putenv("MYSQL_ATTR_SSL_CA={$caPath}");
            $_ENV['MYSQL_ATTR_SSL_CA'] = $caPath;
            $_SERVER['MYSQL_ATTR_SSL_CA'] = $caPath;
            break;
        }
    }
}

// Forward Vercel requests to Laravel's public/index.php
require __DIR__ . '/../public/index.php';
