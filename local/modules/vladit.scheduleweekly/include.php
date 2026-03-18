<?php
/**
 * Файл подключения модуля vladit.scheduleweekly
 * 
 * Битрикс D7 автоматически загружает классы из папки lib/
 * благодаря стандартному неймспейсу модуля.
 */

use Bitrix\Main\Loader;

Loader::registerAutoLoadClasses(
    'vladit.scheduleweekly',
    [
        'Vladit\ScheduleWeekly\ScheduleTable' => '/lib/ScheduleTable.php',
        'Vladit\ScheduleWeekly\Service' => '/lib/Service.php',
        'Vladit\ScheduleWeekly\ScheduleService' => '/lib/ScheduleService.php',
    ]
);
