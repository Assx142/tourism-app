# Турагентство «Мир Путёвок»

Backend информационного ресурса на PHP 8 + MySQL (MVC, ООП).

Вариант 12: Туры, Клиенты, расчёт стоимости с учётом типа питания, фильтр по стране.

## Стек

- PHP 8.x (нативный, без Composer)
- MySQL / MariaDB, PDO, prepared statements
- Кастомный шаблонизатор (`views/`)
- Кастомный обработчик ошибок (`logs/error.log`)

## Структура

```
public/   — точка входа (index.php), .htaccess, CSS
app/      — контроллеры, модели, ядро
views/    — шаблоны (list, form, view)
config/   — настройки
sql/      — dump.sql (схема + сложный SQL-запрос)
```

Подробная документация и инструкции по развёртыванию — в [`project/README.md`](project/README.md).
