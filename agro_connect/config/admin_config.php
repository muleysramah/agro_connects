<?php
// config/admin_config.php - Store sensitive admin configuration

// Change this to a very strong random code!
// Generate a strong code using: https://www.random.org/strings/
$secret_admin_code = 'AGRO123'; // REPLACE THIS WITH A STRONG CODE!

// You can also store multiple codes for different admin levels
$admin_codes = [
    'AGRO123' => 'super_admin',      // Full access
    'AGRO456' => 'content_manager',   // Limited access
    'AGRO789' => 'viewer'             // Read-only access
];

// Maximum number of admin accounts allowed
$max_admin_accounts = 5;
?>