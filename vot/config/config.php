<?php
// App configuration
if (!defined('APP_NAME')) define('APP_NAME', 'Automated Voting System');
if (!defined('BASE_URL')) define('BASE_URL', '/vot'); // Adjust if different virtual host
if (!defined('SESSION_TIMEOUT')) define('SESSION_TIMEOUT', 600); // 10 minutes

// Database configuration
if (!defined('DB_HOST')) define('DB_HOST', '127.0.0.1');
if (!defined('DB_NAME')) define('DB_NAME', 'vot_db');
if (!defined('DB_USER')) define('DB_USER', 'root');
if (!defined('DB_PASS')) define('DB_PASS', '');
if (!defined('DB_CHARSET')) define('DB_CHARSET', 'utf8mb4');
