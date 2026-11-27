<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
define('PUBLIC_PATH', BASE_PATH . '/public');
define('DB_FILE', BASE_PATH . '/data/vulnlab.sqlite');
define('UPLOAD_PATH', PUBLIC_PATH . '/uploads');
define('SECRETS_PATH', BASE_PATH . '/secrets');

define('SITE_NAME', 'Bitácora VULN');

/** Secreto usado para firmar tokens de API (a propósito, en el repo). */
const TOKEN_SECRET = 'firma-de-juguete';