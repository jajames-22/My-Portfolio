<?php
/**
 * Direct Access Configuration (No Login Required)
 * Allows simple add, edit, delete, arrange, and direct Postman / API testing
 */
if (ob_get_level() === 0) {
    ob_start();
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$adminUsername = 'Admin';
$adminId = 1;
