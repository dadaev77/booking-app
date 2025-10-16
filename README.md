# Система бронирования услуг

Веб-приложение для бронирования услуг (квадроциклы и эндуро туры), разработанное на Laravel + Inertia.js

## Технологии

-   **Backend:** Laravel 10.3
-   **Frontend:** Vue.js 3, Inertia.js
-   **Styling:** Tailwind CSS
-   **Database:** SQLite
-   **Build Tool:** Vite

## Функционал

-   Просмотр доступных услуг с различной длительностью
-   Выбор даты из календаря (текущая неделя)
-   Отображение доступных временных слотов
-   Бронирование услуги с указанием имени и телефона
-   Защита от одновременного бронирования одного слота (race condition handling)
-   Валидация рабочего времени (10:00 - 20:00 МСК)
-   Запрет на бронирование в воскресенье

## Установка

### Требования

-   PHP >= 8.1
-   Composer
-   Node.js >= 16.x
-   npm

### Шаги установки

1. Клонируйте репозиторий:

```bash
git clone <repository-url>
cd booking-app
```

2. Установите зависимости PHP:

```bash
composer install
```

3. Установите зависимости JavaScript:

```bash
npm install
```

4. Скопируйте файл окружения:

```bash
cp .env.example .env
```

5. Сгенерируйте ключ приложения:

```bash
php artisan key:generate
```

6. Настройте базу данных в `.env`:

```env
DB_CONNECTION=sqlite
```

7. Создайте файл базы данных:

```bash
# Windows PowerShell
New-Item -Path database/database.sqlite -ItemType File

# Linux/Mac
touch database/database.sqlite
```

8. Выполните миграции и заполните БД:

```bash
php artisan migrate --seed
```

9. Запустите сервер разработки:

```bash
# Терминал 1 - Laravel
php artisan serve

# Терминал 2 - Vite
npm run dev
```

10. Откройте в браузере:

```
http://localhost:8000
```

## Архитектурные особенности

-   Вся бизнес-логика вынесена из контроллеров в сервисы: `app/Services/BookingService.php` и `app/Services/ServiceService.php`.
-   Для валидации входящих данных используются Form Request: `app/Http/Requests/StoreBookingRequest.php`, `app/Http/Requests/AvailableSlotsRequest.php`.
-   Контроллеры максимально упрощены ("тонкие"), отвечают только за получение и возвращение данных, работу делегируют сервисам.

## Структура проекта

```
booking-app/
├── app/
│   ├── Http/Controllers/
│   │   ├── ServiceController.php    # Контроллер услуг
│   │   └── BookingController.php    # Контроллер бронирований
│   ├── Http/Requests/
│   │   ├── StoreBookingRequest.php  # Form Request: валидация создания бронирования
│   │   └── AvailableSlotsRequest.php # Form Request: валидация для доступных слотов
│   ├── Models/
│   │   ├── Service.php              # Модель услуги
│   │   └── Booking.php              # Модель бронирования
│   └── Services/
│       ├── BookingService.php       # Вся бизнес-логика бронирования
│       └── ServiceService.php       # Вся логика по услугам
├── database/
│   ├── migrations/                  # Миграции БД
│   └── seeders/                     # Заполнение тестовыми данными
├── resources/
│   ├── js/
│   │   ├── Pages/
│   │   │   └── Booking/
│   │   │       └── Index.vue        # Главная страница
│   │   └── Components/
│   │       ├── ServiceCard.vue      # Карточка услуги
│   │       ├── Calendar.vue         # Календарь
│   │       ├── TimeSlots.vue        # Временные слоты
│   │       └── BookingModal.vue     # Модальное окно бронирования
│   └── css/
│       └── app.css                  # Стили Tailwind
├── routes/
│   └── web.php                      # Маршруты приложения
└── RACE_CONDITION_HANDLING.md       # Документация по race condition
```

## Структура базы данных

### Таблица: services

| Поле        | Тип      | Описание              |
| ----------- | -------- | --------------------- |
| id          | bigint   | Первичный ключ        |
| name        | string   | Название услуги       |
| duration    | integer  | Длительность (минуты) |
| description | text     | Описание услуги       |
| created_at  | datetime | Дата создания         |
| updated_at  | datetime | Дата обновления       |

### Таблица: bookings

| Поле         | Тип      | Описание                                   |
| ------------ | -------- | ------------------------------------------ |
| id           | bigint   | Первичный ключ                             |
| service_id   | bigint   | Внешний ключ на services                   |
| client_name  | string   | Имя клиента                                |
| client_phone | string   | Телефон клиента                            |
| start_time   | datetime | Время начала                               |
| end_time     | datetime | Время окончания (+ 30 мин на обслуживание) |
| status       | enum     | Статус (active, cancelled, completed)      |
| created_at   | datetime | Дата создания                              |
| updated_at   | datetime | Дата обновления                            |

**Индексы:**

-   `service_id, start_time, end_time` — для быстрого поиска конфликтов
-   `status` — для фильтрации активных бронирований

**Связи:**

-   services → bookings (1:N)

## Обработка Race Condition

Приложение использует **пессимистические блокировки** для предотвращения одновременного бронирования одного слота:

1. **Транзакции БД** — атомарность операций
2. **lockForUpdate()** — блокировка строк на время транзакции
3. **Проверка пересечений** — все возможные варианты конфликтов
4. **Индексы** — оптимизация производительности

Подробнее: [RACE_CONDITION_HANDLING.md](RACE_CONDITION_HANDLING.md)

## Бизнес-правила

-   ✅ Бронирование возможно только с 10:00 до 20:00 МСК
-   ✅ В воскресенье бронирование недоступно
-   ✅ Время бронирования = длительность услуги + 30 минут на обслуживание
-   ✅ Невозможно забронировать пересекающиеся слоты

## Автор

Тестовое задание от "Xpresent"

## Лицензия

MIT

## Все скриншоты

![](public/GitHubImages/1.png)
1

![](public/GitHubImages/2.png)
2

![](public/GitHubImages/3.png)
3

![](public/GitHubImages/4.png)
4

![](public/GitHubImages/5.png)
5

![](public/GitHubImages/6.png)
6
