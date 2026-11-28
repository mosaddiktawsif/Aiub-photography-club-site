<?php

// ---- Database 
define('DB_HOST', '127.0.0.1');
define('DB_PORT', 3306);
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'aiub_photography');

// ---- Application 
define('APP_NAME', 'AIUB Photography Club');
define('DEBUG', false);                     
define('DEV_SHOW_VERIFY_LINK', true);        
define('MAIL_FROM', 'no-reply@aiubpc.local');
define('ACTIVE_DAYS', 30);                  

// ---- Business rules
define('CATEGORIES', ['Landscape', 'Portrait', 'Street', 'Wildlife', 'Macro', 'Event', 'Abstract']);
define('PHOTO_ROLES', ['General', 'Landscape', 'Portrait', 'Street', 'Wildlife', 'Macro', 'Event', 'Abstract']);
define('EXHIBITION_TYPES', ['Online', 'Gallery', 'Competition']);
define('SUBMISSION_STATUSES', ['Submitted', 'Accepted', 'Rejected']);
define('STORY_MIN', 3);
define('STORY_MAX', 10);
define('MIN_PASSWORD', 8);

// ---- Photo storage optimisation
define('MAX_UPLOAD_BYTES', 5 * 1024 * 1024); 
define('MAX_IMAGE_DIM', 1920);               
define('THUMB_DIM', 480);                    
define('JPEG_QUALITY', 82);

// ---- Paths 
date_default_timezone_set('Asia/Dhaka');
define('ROOT_PATH', str_replace('\\', '/', realpath(__DIR__ . '/..')));
define('UPLOAD_PATH', ROOT_PATH . '/uploads');
define('VIEW_PATH', ROOT_PATH . '/Views');

$__doc  = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
$__doc  = $__doc ? str_replace('\\', '/', $__doc) : '';
$__base = ($__doc !== '' && stripos(ROOT_PATH, $__doc) === 0) ? substr(ROOT_PATH, strlen($__doc)) : '';
define('BASE_URL', rtrim($__base, '/'));   
unset($__doc, $__base);
