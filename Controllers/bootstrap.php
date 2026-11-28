<?php

if (!defined('APP_BOOTSTRAPPED')) {
    define('APP_BOOTSTRAPPED', true);

    require_once __DIR__ . '/../config/config.php';

    error_reporting(E_ALL);
    ini_set('display_errors', DEBUG ? '1' : '0');

    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
        session_start();
    }

    foreach (['db', 'UserModel', 'ExhibitionModel', 'SubmissionModel', 'ContentModel', 'AnalyticsModel'] as $m) {
        require_once ROOT_PATH . '/Models/' . $m . '.php';
    }
    require_once __DIR__ . '/helpers.php';
    require_once __DIR__ . '/imageService.php';

    set_exception_handler(function ($e) {
        error_log('[AIUBPC] ' . $e);
        if (!headers_sent()) http_response_code(500);
        echo '<h1>Something went wrong</h1><p>Please go back and try again.</p>';
        if (DEBUG) echo '<pre>' . htmlspecialchars((string) $e) . '</pre>';
    });
}
