<?php

declare(strict_types=1);

namespace {{CLASS_PREFIX}};

use Bitrix\Main\EventManager;

final class ServiceProvider
{
    private static bool $registered = false;

    public static function register(): void
    {
        if (self::$registered) {
            return;
        }

        self::bindEvents();
        self::$registered = true;
    }

    private static function bindEvents(): void
    {
        $em = EventManager::getInstance();
        // $em->addEventHandler('main', 'OnPageStart', [Handler::class, 'handle']);
    }
}
