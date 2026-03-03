<?php

declare(strict_types=1);

use Bitrix\Main\Loader;

$composerAutoload = __DIR__ . '/vendor/autoload.php';
if (file_exists($composerAutoload)) {
    require_once $composerAutoload;
}

// Регистрируем ServiceProvider при подключении модуля
\{{CLASS_PREFIX}}\ServiceProvider::register();
