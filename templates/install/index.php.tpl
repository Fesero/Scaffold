<?php

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ModuleManager;
use Bitrix\Main\EventManager;

Loc::loadMessages(__FILE__);

class {{CLASS_PREFIX}} extends CModule
{
    public string $MODULE_ID          = '{{MODULE_ID}}';
    public string $MODULE_VERSION     = '1.0.0';
    public string $MODULE_VERSION_DATE = '{{DATE}}';
    public string $MODULE_NAME        = '{{DESCRIPTION}}';
    public string $MODULE_DESCRIPTION = '{{DESCRIPTION}}';
    public string $PARTNER_NAME       = '{{AUTHOR}}';

    public function __construct()
    {
        $this->MODULE_VERSION      = '1.0.0';
        $this->MODULE_VERSION_DATE = '{{DATE}}';
    }

    public function DoInstall(): bool
    {
        ModuleManager::registerModule($this->MODULE_ID);
        $this->InstallDB();
        $this->InstallEvents();
        return true;
    }

    public function DoUninstall(): bool
    {
        $this->UnInstallEvents();
        $this->UnInstallDB();
        ModuleManager::unRegisterModule($this->MODULE_ID);
        return true;
    }

    public function InstallDB(): void {}
    public function UnInstallDB(): void {}
    public function InstallEvents(): void {}
    public function UnInstallEvents(): void {}
}
