<?php

use Bitrix\Main\ModuleManager;
use Bitrix\Main\Application;
use Bitrix\Main\Loader;

/**
 * Класс установки модуля vladit.scheduleweekly
 */
class vladit_scheduleweekly extends CModule
{
    public $MODULE_ID = 'vladit.scheduleweekly';
    public $MODULE_VERSION = '1.0.0';
    public $MODULE_VERSION_DATE = '2026-03-18';
    public $MODULE_NAME = 'Расписание врача (еженедельное)';
    public $MODULE_DESCRIPTION = 'Модуль для управления еженедельным расписанием работы врача';
    public $PARTNER_NAME = 'Vladit';
    public $PARTNER_URI = '';

    public function DoInstall()
    {
        ModuleManager::registerModule($this->MODULE_ID);
        $this->InstallDB();
        $this->InstallFiles();
    }

    public function DoUninstall()
    {
        $this->UnInstallFiles();
        $this->UnInstallDB();
        ModuleManager::unRegisterModule($this->MODULE_ID);
    }

    public function InstallDB()
    {
        Loader::includeModule($this->MODULE_ID);
        
        $connection = Application::getConnection();
        $tableName = \Vladit\ScheduleWeekly\ScheduleTable::getTableName();
        
        if (!$connection->isTableExists($tableName)) {
            \Vladit\ScheduleWeekly\ScheduleTable::getEntity()->createDbTable();
        }
    }

    public function UnInstallDB()
    {
        Loader::includeModule($this->MODULE_ID);
        
        $connection = Application::getConnection();
        $tableName = \Vladit\ScheduleWeekly\ScheduleTable::getTableName();
        
        if ($connection->isTableExists($tableName)) {
            $connection->dropTable($tableName);
        }
    }

    public function InstallFiles()
    {
        CopyDirFiles(
            __DIR__ . '/admin',
            $_SERVER['DOCUMENT_ROOT'] . '/bitrix/admin',
            true,
            true
        );
    }

    public function UnInstallFiles()
    {
        DeleteDirFiles(
            __DIR__ . '/admin',
            $_SERVER['DOCUMENT_ROOT'] . '/bitrix/admin'
        );
    }
}
