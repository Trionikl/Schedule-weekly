<?php

namespace Vladit\ScheduleWeekly;

use Bitrix\Main\ArgumentException;

/**
 * Бизнес-логика модуля расписания
 */
class ScheduleService
{
    private static bool $isDebug = false;

    /**
     * Дни недели
     */
    private static array $daysOfWeek = [
        1 => 'Понедельник',
        2 => 'Вторник',
        3 => 'Среда',
        4 => 'Четверг',
        5 => 'Пятница',
        6 => 'Суббота',
        7 => 'Воскресенье',
    ];

    /**
     * Получить все дни недели
     */
    public static function getDaysOfWeek(): array
    {
        return self::$daysOfWeek;
    }

    /**
     * Получить расписание на все дни недели
     */
    public static function getAllSchedule(): array
    {
        try {
            $dbRecords = ScheduleTable::getList()->fetchAll();
            $schedule = [];

            foreach ($dbRecords as $record) {
                $schedule[$record['DAY_OF_WEEK']] = $record;
            }

            // Заполняем пустые дни значениями по умолчанию
            foreach (self::$daysOfWeek as $dayId => $dayName) {
                if (!isset($schedule[$dayId])) {
                    $schedule[$dayId] = [
                        'DAY_OF_WEEK' => $dayId,
                        'IS_WORKING' => 'N',
                        'TIME_START' => '09:00',
                        'TIME_END' => '18:00',
                    ];
                }
            }

            ksort($schedule);

            Service::writeToFile(
                data: $schedule,
                varName: __METHOD__ . '_result',
                isDebug: self::$isDebug
            );

            return $schedule;
        } catch (\Throwable $e) {
            Service::logThrowable(e: $e, context: __METHOD__, isDebug: self::$isDebug);
            return [];
        }
    }

    /**
     * Сохранить расписание
     *
     * @param array $scheduleData Данные расписания [dayId => [IS_WORKING, TIME_START, TIME_END]]
     * @return bool
     * @throws ArgumentException
     */
    public static function saveSchedule(array $scheduleData): bool
    {
        try {
            foreach ($scheduleData as $dayId => $data) {
                // Валидация дня недели
                if (!isset(self::$daysOfWeek[(int)$dayId])) {
                    throw new ArgumentException("Некорректный день недели: {$dayId}");
                }

                $isWorking = isset($data['IS_WORKING']) && $data['IS_WORKING'] === 'Y' ? 'Y' : 'N';
                $timeStart = !empty($data['TIME_START']) ? htmlspecialcharsbx($data['TIME_START']) : '';
                $timeEnd = !empty($data['TIME_END']) ? htmlspecialcharsbx($data['TIME_END']) : '';

                // Валидация времени
                if ($isWorking === 'Y') {
                    if (empty($timeStart) || empty($timeEnd)) {
                        throw new ArgumentException("Для рабочего дня необходимо указать время начала и окончания");
                    }
                    if (!self::isValidTime($timeStart) || !self::isValidTime($timeEnd)) {
                        throw new ArgumentException("Некорректный формат времени");
                    }
                }

                $existing = ScheduleTable::getList([
                    'filter' => ['DAY_OF_WEEK' => (int)$dayId],
                ])->fetch();

                if ($existing) {
                    ScheduleTable::update($existing['ID'], [
                        'IS_WORKING' => $isWorking,
                        'TIME_START' => $timeStart,
                        'TIME_END' => $timeEnd,
                    ]);
                } else {
                    ScheduleTable::add([
                        'DAY_OF_WEEK' => (int)$dayId,
                        'IS_WORKING' => $isWorking,
                        'TIME_START' => $timeStart,
                        'TIME_END' => $timeEnd,
                    ]);
                }
            }

            Service::writeToFile(
                data: $scheduleData,
                varName: __METHOD__ . '_saved',
                isDebug: self::$isDebug
            );

            return true;
        } catch (\Throwable $e) {
            Service::logThrowable(e: $e, context: __METHOD__, isDebug: self::$isDebug);
            throw $e;
        }
    }

    /**
     * Проверить корректность времени (HH:MM)
     */
    private static function isValidTime(string $time): bool
    {
        return preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $time) === 1;
    }

    /**
     * Получить расписание для конкретного дня
     */
    public static function getDaySchedule(int $dayId): ?array
    {
        if (!isset(self::$daysOfWeek[$dayId])) {
            return null;
        }

        $record = ScheduleTable::getList([
            'filter' => ['DAY_OF_WEEK' => $dayId],
        ])->fetch();

        if (!$record) {
            return [
                'DAY_OF_WEEK' => $dayId,
                'IS_WORKING' => 'N',
                'TIME_START' => '09:00',
                'TIME_END' => '18:00',
            ];
        }

        return $record;
    }

    /**
     * Проверить, является ли день рабочим
     */
    public static function isWorkingDay(int $dayId): bool
    {
        $schedule = self::getDaySchedule($dayId);
        return $schedule !== null && $schedule['IS_WORKING'] === 'Y';
    }

    /**
     * Получить время работы для дня
     */
    public static function getWorkingHours(int $dayId): ?array
    {
        if (!self::isWorkingDay($dayId)) {
            return null;
        }

        $schedule = self::getDaySchedule($dayId);
        return [
            'start' => $schedule['TIME_START'],
            'end' => $schedule['TIME_END'],
        ];
    }
}
