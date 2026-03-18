<?php

require_once($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_admin_before.php');

use Bitrix\Main\Loader;
use Bitrix\Main\Application;
use Vladit\ScheduleWeekly\ScheduleService;
use Vladit\ScheduleWeekly\ScheduleTable;

// Подключение модуля
Loader::includeModule('vladit.scheduleweekly');

// Проверка прав доступа
if ($APPLICATION->GetGroupRight('main') < 'R') {
    $APPLICATION->AuthForm('Доступ запрещен');
}

$request = Application::getInstance()->getContext()->getRequest();
$daysOfWeek = ScheduleService::getDaysOfWeek();

// Обработка сохранения данных
if ($request->isPost() && check_bitrix_sessid() && $request->getPost('save')) {
    $scheduleData = $request->getPost('SCHEDULE');

    try {
        ScheduleService::saveSchedule($scheduleData);
        LocalRedirect('vladit_schedule_edit.php?lang=' . LANGUAGE_ID . '&success=Y');
    } catch (\Bitrix\Main\ArgumentException $e) {
        CAdminMessage::ShowMessage([
            'MESSAGE' => 'Ошибка сохранения: ' . $e->getMessage(),
            'TYPE' => 'ERROR',
        ]);
    } catch (\Throwable $e) {
        CAdminMessage::ShowMessage([
            'MESSAGE' => 'Произошла ошибка: ' . $e->getMessage(),
            'TYPE' => 'ERROR',
        ]);
    }
}

// Чтение данных для формы
$currentSchedule = ScheduleService::getAllSchedule();

require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_admin_after.php');

// Вывод сообщения об успешном сохранении
if ($request->getQuery('success') === 'Y') {
    CAdminMessage::ShowMessage([
        'MESSAGE' => 'Расписание успешно сохранено',
        'TYPE' => 'OK',
    ]);
}

$aTabs = [
    [
        'DIV' => 'edit1',
        'TAB' => 'График работы',
        'ICON' => 'main_user_edit',
        'TITLE' => 'Настройка еженедельного расписания врача',
    ],
];

$tabControl = new CAdminTabControl('tabControl', $aTabs);
?>

<form method="POST" action="<?=$APPLICATION->GetCurPage()?>" name="schedule_form">
    <?=bitrix_sessid_post()?>
    <?php $tabControl->Begin(); ?>
    <?php $tabControl->BeginNextTab(); ?>

    <tr>
        <td colspan="2">
            <table class="internal" width="100%">
                <tr class="heading">
                    <td>День недели</td>
                    <td style="text-align: center;">Рабочий день</td>
                    <td style="text-align: center;">Время начала</td>
                    <td style="text-align: center;">Время окончания</td>
                </tr>
                <?php foreach ($daysOfWeek as $dayId => $dayName):
                    $dayData = $currentSchedule[$dayId] ?? [
                        'IS_WORKING' => 'N',
                        'TIME_START' => '09:00',
                        'TIME_END' => '18:00',
                    ];
                    $isChecked = ($dayData['IS_WORKING'] === 'Y') ? 'checked' : '';
                ?>
                <tr>
                    <td><strong><?=$dayName?></strong></td>
                    <td style="text-align: center;">
                        <input
                            type="checkbox"
                            name="SCHEDULE[<?=$dayId?>][IS_WORKING]"
                            value="Y"
                            <?=$isChecked?>
                            onchange="toggleTimeInputs(this, 'time_start_<?=$dayId?>', 'time_end_<?=$dayId?>')"
                        >
                    </td>
                    <td style="text-align: center;">
                        <input
                            type="time"
                            id="time_start_<?=$dayId?>"
                            name="SCHEDULE[<?=$dayId?>][TIME_START]"
                            value="<?=$dayData['TIME_START']?>"
                            <?=($dayData['IS_WORKING'] !== 'Y') ? 'disabled' : ''?>
                        >
                    </td>
                    <td style="text-align: center;">
                        <input
                            type="time"
                            id="time_end_<?=$dayId?>"
                            name="SCHEDULE[<?=$dayId?>][TIME_END]"
                            value="<?=$dayData['TIME_END']?>"
                            <?=($dayData['IS_WORKING'] !== 'Y') ? 'disabled' : ''?>
                        >
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </td>
    </tr>

    <?php $tabControl->Buttons(); ?>
    <input type="submit" name="save" value="Сохранить" title="Сохранить расписание" class="adm-btn-save">
    <?php $tabControl->End(); ?>
</form>

<script>
/**
 * Блокировка/разблокировка полей времени при изменении чекбокса "Рабочий день"
 */
function toggleTimeInputs(checkbox, startId, endId) {
    var startTime = document.getElementById(startId);
    var endTime = document.getElementById(endId);

    if (checkbox.checked) {
        startTime.disabled = false;
        endTime.disabled = false;
    } else {
        startTime.disabled = true;
        endTime.disabled = true;
    }
}
</script>

<?php require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/epilog_admin.php'); ?>
