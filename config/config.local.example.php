<?php
declare(strict_types=1);

/**
 * Local sensitive configuration (copy to config/config.local.php — ignored by git)
 * Generate hash via: php -r "echo password_hash('YOUR_STRONG_PASSWORD', PASSWORD_DEFAULT);"
 */
return [
    'admin_password_hash' => '',
];
