<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
define('PUBLIC_PATH', BASE_PATH . '/public');
define('UPLOAD_PATH', PUBLIC_PATH . '/uploads');
define('SECRETS_PATH', BASE_PATH . '/secrets');

define('SITE_NAME', 'Bitácora VULN');

// MariaDB / MySQL
const DB_HOST = '127.0.0.1';
const DB_NAME = 'vulnlab';
const DB_USER = 'vulnlab';
const DB_PASS = 'vulnlab';

const TOKEN_SECRET = 'firma-de-juguete';
