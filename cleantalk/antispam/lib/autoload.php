<?php

/**
 * Autoloader for CleanTalk common libraries (phpBB extension).
 * Loads constants and registers PSR-4 style class autoloader.
 */

if (!defined('IN_PHPBB')) {
    exit;
}

require_once __DIR__ . '/constants.php';

// 1. Подключаем стандартный автозагрузчик Composer для всех пакетов Cleantalk\Common\* из vendor/
$composer_autoload = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';
if (file_exists($composer_autoload)) {
    require_once $composer_autoload;
}

// 2. Свой автозагрузчик оставляем ТОЛЬКО для адаптеров Cleantalk\Custom\* из lib/
spl_autoload_register(function ($class) {
    if (strpos($class, 'Cleantalk\\Custom') === 0) {
        $class_path = str_replace('\\', DIRECTORY_SEPARATOR, $class);
        $class_file = __DIR__ . DIRECTORY_SEPARATOR . $class_path . '.php';
        if (file_exists($class_file)) {
            require_once $class_file;
        }
    }
});

