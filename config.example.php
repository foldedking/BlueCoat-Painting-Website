<?php
// Database settings: environment variables override local defaults.
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'bluecoat_painting');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');

// TLS certificate path for the online TiDB connection.
define('DB_SSL_CA', getenv('DB_SSL_CA') ?: '');

define('SITE_NAME', 'BlueCoat Painting');
define('SITE_PHONE', '+1 (473) 418-2155');
define('SITE_EMAIL', 'jerrycharles@gmail.com');

define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('MAX_UPLOAD_BYTES', 5 * 1024 * 1024);

