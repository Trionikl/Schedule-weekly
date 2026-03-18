<?php

namespace Vladit\ScheduleWeekly;

use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\StringField;
use Bitrix\Main\ORM\Fields\BooleanField;

/**
 * ORM-класс для таблицы расписания врачей
 */
class ScheduleTable extends DataManager
{
    public static function getTableName()
    {
        return 'vit_schedule';
    }

    public static function getMap()
    {
        return [
            new IntegerField('ID', [
                'primary' => true,
                'autocomplete' => true,
            ]),
            new IntegerField('DAY_OF_WEEK', [
                'required' => true,
                'title' => 'День недели (1-7)',
            ]),
            new BooleanField('IS_WORKING', [
                'values' => ['N', 'Y'],
                'default_value' => 'Y',
                'title' => 'Рабочий день',
            ]),
            new StringField('TIME_START', [
                'size' => 5,
                'title' => 'Начало (HH:MM)',
            ]),
            new StringField('TIME_END', [
                'size' => 5,
                'title' => 'Конец (HH:MM)',
            ]),
        ];
    }
}
