# Турагентство «Мир Путёвок» — Вариант 12

Backend информационного ресурса на стеке PHP 8.x + MySQL (MVC, ООП).
Развёртывание: виртуальный хостинг (Beget и аналоги).

## Стек и структура

- PHP 8.x, native PDO (без Composer)
- MySQL/MariaDB, InnoDB, Foreign Keys
- Архитектурный паттерн MVC
- Кастомный шаблонизатор (папка `views/`)

```
public/            — точка входа (index.php), .htaccess, статика (css/js)
app/core/          — Router, View, Model, Database (PDO), ErrorHandler
app/models/        — Tour, Client
app/controllers/   — HomeController, TourController, ApiController, TestController
views/             — представления (layouts, partials, tour, home, errors)
config/            — app.php (настройки), db.php (БД; исключён из git)
sql/               — dump.sql (создание БД + сложный SQL-запрос)
logs/              — error.log (пишутся ошибки; пустое содержимое в git не попадает)
```

## Вариант 12 (Турагентство)

Сущности: **Туры** и **Клиенты** (+ таблица `bookings` — связь многие-ко-многим).

Бизнес-логика:
- **Расчёт стоимости тура с учётом типа питания**:
  `(base_price + надбавка за тип питания) × дней × человек`.
  Надбавки заданы в `config/app.php` (`MEAL_TYPE_SURCHARGE`): RO=0, BB=1200, HB=2500, AI=4800, UAI=6500 ₽/сутки/чел.
- **Фильтр по стране** (`/tour/list?country_id=N`).
- Сортировка по цене и дням.

## Маршруты

| Маршрут | Описание |
|---|---|
| `/` | Главная |
| `/tour/list` | Список туров (фильтр, сортировка, расчёт) |
| `/tour/create` | Форма создания / POST — создание |
| `/tour/edit/{id}` | Форма редактирования / POST — обновление |
| `/tour/view/{id}` | Карточка тура + «недавно просмотренные» |
| `/tour/delete/{id}` | Удаление |
| `/api/tours` | REST API (JSON) |

## REST API (задание №4)

Эндпоинт `GET /api/tours` возвращает список туров с вычисленной стоимостью в JSON.
Базовая проверка безопасности:
- только HTTP-метод **GET** (POST → 405);
- токен в заголовке `Authorization: Bearer <API_TOKEN>` (иначе → 401).

```
Authorization: Bearer tourg_14_secret_key_2026
GET /api/tours?country_id=1
```

## БД и сложный запрос

`sql/dump.sql` создаёт БД `tourism_db`, таблицы `countries`, `tours`, `clients`,
`bookings` со связями (FOREIGN KEY) и тестовыми данными, а также выполняет
сложный SQL-запрос с **JOIN + GROUP BY + HAVING**: для каждой страны считаются
количество туров, бронирований, суммарная выручка и средний чек; `HAVING`
оставляет страны, чей доход выше среднего. Текст запроса продублирован в `sql_dump.sql` (корень).

## Развёртывание на хостинге

1. Создайте БД в панели управления хостингом.
2. Укажите данные подключения в `config/db.php` (файл исключён из git).
3. Импортируйте `sql/dump.sql` через phpMyAdmin.
4. Загрузите содержимое `public/` в `public_html`, остальные папки — выше корня домена
   (или загрузите проект целиком и настройте корень на `public/`).
5. Права на папки `logs/` и `uploads/` — `755` (при необходимости `777`).

## Отладка

`XDebug` на хостинге недоступен. Реализован кастомный обработчик ошибок
(`app/core/ErrorHandler.php`): все ошибки и исключения пишутся с stack trace
в `logs/error.log`, на экран пользователю выводится только безопасная заглушка 500.
Демонстрация: маршрут `/test-error` вызывает намеренное деление на ноль.

Для просмотра ошибок в браузере (локально) используйте проверку `logs/error.log`.

## Git

Продемонстрировано ветвление:

```
git init
git branch -M main
git add -A && git commit -m "base"
git checkout -b feature/api   # реализация REST API (задание №4)
git commit -m "feat(api): ..."
git checkout main
git merge feature/api
git log --graph --oneline
```

Файл `.gitignore` исключает `config/db.php`, `logs/*.log`, `uploads/` и прочее.