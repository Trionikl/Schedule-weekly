# Changelog

Все изменения в проекте `vladit.scheduleweekly` будут задокументированы в этом файле.

Формат ведения соответствует [Keep a Changelog](https://keepachangelog.com/ru/1.0.0/).
Проект следует [Semantic Versioning](https://semver.org/lang/ru/).

## [1.0.0] - 2026-03-19

### Добавлено
- Первый релиз модуля управления еженедельным расписанием врача
- ORM-класс `ScheduleTable` для работы с таблицей `vit_schedule`
- Сервис `ScheduleService` для бизнес-логики расписания
- Сервис `Service` для логирования операций
- Административная страница настройки расписания
- Валидация данных при сохранении (дни недели, формат времени)
- Автозаполнение дней недели значениями по умолчанию
- Методы API:
  - `ScheduleService::getAllSchedule()` — получить расписание на все дни
  - `ScheduleService::getDaySchedule($dayId)` — получить расписание на конкретный день
  - `ScheduleService::isWorkingDay($dayId)` — проверить, рабочий ли день
  - `ScheduleService::getWorkingHours($dayId)` — получить время работы
  - `ScheduleService::getDaysOfWeek()` — получить список дней недели
  - `ScheduleService::saveSchedule($data)` — сохранить расписание

### Изменения
- Начальная версия модуля

---

## [Unreleased]

### В разработке
- 
