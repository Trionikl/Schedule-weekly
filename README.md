# vladit.scheduleweekly

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)
[![Bitrix](https://img.shields.io/badge/Bitrix-25.100.500+-green.svg)](https://www.1c-bitrix.ru/)
[![PHP](https://img.shields.io/badge/PHP-8.0+-blue.svg)](https://www.php.net/)

**Модуль управления еженедельным расписанием врача для 1С-Битрикс**

---

## 📋 Описание

Модуль `vladit.scheduleweekly` предоставляет функционал для настройки еженедельного графика работы врача. Администратор может указать рабочие дни и время приёма для каждого дня недели (Понедельник–Воскресенье).

**Основные возможности:**

- ✅ Настройка рабочих дней недели (1–7)
- ✅ Установка времени начала и окончания приёма
- ✅ Отметка выходных дней
- ✅ Валидация данных при сохранении
- ✅ Логирование операций (опционально)

---

## 📦 Установка

### Вариант 1: Клонирование репозитория

```bash
git clone https://github.com/yourusername/vladit.scheduleweekly.git
```

Затем скопируйте модуль в директорию сайта:

```bash
cp -r vladit.scheduleweekly/local/modules/vladit.scheduleweekly /path/to/bitrix/local/modules/
```

### Вариант 2: Ручная установка

1. Скопируйте папку модуля в директорию сайта:

   ```
   /local/modules/vladit.scheduleweekly/
   ```

2. В административной панели перейдите:

   ```
   Настройки → Настройки продукта → Модули
   ```

3. Найдите модуль **«Расписание врача (еженедельное)»** и нажмите **«Установить»**

4. После установки в базе данных будет создана таблица `vit_schedule`

---

## 📚 Документация

Полная документация находится в папке модуля:
- [README модуля](local/modules/vladit.scheduleweekly/README.md)
- [Changelog](CHANGELOG.md)
- [Лицензия](LICENSE)

---

## 🗂️ Структура репозитория

```
Schedule-weekly/
├── .editorconfig              # Настройки форматирования кода
├── .gitattributes             # Настройки Git
├── .gitignore                 # Игнорируемые файлы
├── CHANGELOG.md               # История изменений
├── LICENSE                    # Лицензия MIT
├── README.md                  # Этот файл
└── local/
    └── modules/
        └── vladit.scheduleweekly/
            ├── admin/                 # Административные файлы
            ├── install/               # Установщик модуля
            ├── lib/                   # Классы модуля (ORM, Service)
            ├── include.php            # Подключение модуля
            └── README.md              # Документация модуля
```

---

## 🔌 Быстрый старт

### Получить расписание на все дни недели

```php
use Bitrix\Main\Loader;
use Vladit\ScheduleWeekly\ScheduleService;

Loader::includeModule('vladit.scheduleweekly');

$schedule = ScheduleService::getAllSchedule();
```

### Проверить, рабочий ли день

```php
use Bitrix\Main\Loader;
use Vladit\ScheduleWeekly\ScheduleService;

Loader::includeModule('vladit.scheduleweekly');

$isWorking = ScheduleService::isWorkingDay(1); // true/false для понедельника
```

Больше примеров в [документации модуля](local/modules/vladit.scheduleweekly/README.md).

---

## 🛠️ Требования

- 1С-Битрикс: **25.100.500** или выше
- PHP: **8.0** или выше

---

## 📄 Лицензия

Модуль распространяется по лицензии [MIT](LICENSE).

---

## 📝 Changelog

История изменений доступна в файле [CHANGELOG.md](CHANGELOG.md).
