<?php
// config.php
session_start();
date_default_timezone_set('Europe/Kiev');

define('SITE_NAME', 'NAVI CS2');
define('SURVEY_DIR', __DIR__ . '/survey/');

// Створюємо папку survey якщо не існує
if (!file_exists(SURVEY_DIR)) {
    mkdir(SURVEY_DIR, 0777, true);
}

// Функція для безпечного виводу
function safe($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
?>