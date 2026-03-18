<?php
/**
 * Меню модуля vladit.scheduleweekly в административной части
 */
return [
    [
        'parent_menu' => 'global_menu_services',
        'sort' => 100,
        'text' => 'Расписание врача',
        'title' => 'Настройка графика работы врача',
        'url' => 'vladit_schedule_edit.php?lang=' . LANGUAGE_ID,
        'icon' => 'sys_menu_icon',
        'page_icon' => 'sys_page_icon',
        'items_id' => 'menu_vladit_scheduleweekly',
    ],
];
