<?php

namespace Vladit\ScheduleWeekly;

use Bitrix\Main\Diag\Debug;

/**
 * Сервис логирования модуля vladit.scheduleweekly
 */
class Service
{
    private static bool $isDebug = false;

    /**
     * Запись данных в лог-файл
     *
     * @param mixed $data Данные для логирования
     * @param string $varName Имя переменной / описание
     * @param string $fileName Путь к файлу лога
     * @param bool $isDebug Флаг отладки
     */
    public static function writeToFile(
        mixed $data,
        string $varName = '',
        string $fileName = '/local/logs/vladit_scheduleweekly.log',
        ?bool $isDebug = null
    ): void {
        $isDebug = $isDebug ?? self::$isDebug;
        
        if (!$isDebug) {
            return;
        }

        $timestamp = '[' . date('Y-m-d H:i:s') . '] ';

        if (empty($varName)) {
            if (is_string($data)) {
                $data = $timestamp . $data;
            } elseif (is_array($data) || is_object($data)) {
                $prefixedData = [
                    'timestamp' => date('Y-m-d H:i:s'),
                    'data' => $data,
                ];
                Debug::writeToFile($prefixedData, $varName, $fileName);
                return;
            }
        } else {
            $varName = $timestamp . $varName;
        }

        Debug::writeToFile($data, $varName, $fileName);
    }

    /**
     * Логирование ошибок/исключений
     *
     * @param \Throwable $e Объект ошибки или исключения
     * @param string $context Контекст ошибки
     * @param bool $isDebug Флаг отладки
     */
    public static function logThrowable(
        \Throwable $e,
        string $context = 'CRITICAL_ERROR',
        ?bool $isDebug = null
    ): void {
        $isDebug = $isDebug ?? self::$isDebug;
        
        if (!$isDebug) {
            return;
        }

        $message = sprintf(
            '[%s] %s | Файл: %s | Строка: %d',
            get_class($e),
            $e->getMessage(),
            $e->getFile(),
            $e->getLine()
        );

        self::writeToFile(
            data: $message,
            varName: $context,
            fileName: '/local/logs/vladit_scheduleweekly.log',
            isDebug: $isDebug
        );
    }
}
