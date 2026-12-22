-- =====================================================================
--  Вариант 12. Турагентство (Туры, Клиенты)
--  БД: tourism_db
--  Сложный SQL-запрос (JOIN + GROUP BY + HAVING) — см. в конце файла.
-- =====================================================================

CREATE DATABASE IF NOT EXISTS tourism_db
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE tourism_db;

-- ---------------------------------------------------------------------
-- Таблица стран (справочник для фильтра по стране)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS countries (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    code VARCHAR(4) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Таблица туров (основная сущность)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS tours (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    country_id INT UNSIGNED NOT NULL,
    days_count INT UNSIGNED NOT NULL DEFAULT 7,
    persons_count INT UNSIGNED NOT NULL DEFAULT 1,
    base_price DECIMAL(10,2) NOT NULL DEFAULT 0,   -- цена за сутки на человека
    meal_type ENUM('RO','BB','HB','AI','UAI') NOT NULL DEFAULT 'RO',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_tours_country FOREIGN KEY (country_id)
        REFERENCES countries(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Таблица клиентов (вторая сущность варианта)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS clients (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(120) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Таблица бронирований (связка тур <-> клиент, добавочная связь)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS bookings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tour_id INT UNSIGNED NOT NULL,
    client_id INT UNSIGNED NOT NULL,
    start_date DATE NOT NULL,
    total_price DECIMAL(12,2) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_bookings_tour FOREIGN KEY (tour_id)
        REFERENCES tours(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_bookings_client FOREIGN KEY (client_id)
        REFERENCES clients(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Тестовые данные
-- ---------------------------------------------------------------------
INSERT INTO countries (name, code) VALUES
('Турция',   'TR'),
('Египет',   'EG'),
('Таиланд',  'TH'),
('Греция',   'GR'),
('ОАЭ',      'AE'),
('Италия',   'IT'),
('Испания',  'ES');

INSERT INTO tours (title, country_id, days_count, persons_count, base_price, meal_type) VALUES
('Стамбул и побережье Анталии', 1, 8, 2, 4500, 'AI'),
('Хургада и Красное море',      2, 10, 2, 3800, 'HB'),
('Курорт Пхукет',               3, 14, 2, 5200, 'BB'),
('Санторини: остров вулкана',   4, 9, 1,  6000, 'BB'),
('Дубай: город будущего',       5, 7,  2, 7500, 'AI'),
('Тоскана на колёсах',          6, 11, 2, 5100, 'HB'),
('Коста-Брава для семьи',       7, 12, 4, 3200, 'UAI');

INSERT INTO clients (full_name, phone, email) VALUES
('Иванов Алексей Петрович',      '+7 900 111-22-33', 'ivanov@mail.ru'),
('Петрова Мария Сергеевна',      '+7 901 222-33-44', 'petrova@mail.ru'),
('Сидоров Дмитрий Игоревич',     '+7 902 333-44-55', 'sidorov@mail.ru'),
('Кузнецова Анна Владимировна',  '+7 903 444-55-66', 'kuznetsova@mail.ru');

INSERT INTO bookings (tour_id, client_id, start_date, total_price) VALUES
(1, 1, '2026-07-01', 152000.00),
(2, 2, '2026-08-10', 98000.00),
(3, 3, '2026-09-05', 210000.00),
(1, 4, '2026-07-15', 152000.00),
(5, 1, '2026-10-20', 165000.00);

-- =====================================================================
--  СЛОЖНЫЙ SQL-ЗАПРОС (JOIN + GROUP BY + HAVING)
--
--  Сводная информация по турагентству: для каждой страны считаем сумму
--  выручки от бронирований, общий доход и количество проданных туров.
--  HAVING оставляет только те страны, общий доход по которым превышает
--  средний доход по одной стране.
-- =====================================================================
SELECT
    c.name                                            AS country_name,
    COUNT(DISTINCT t.id)                              AS tours_count,
    COUNT(b.id)                                       AS bookings_count,
    ROUND(SUM(b.total_price), 2)                      AS total_revenue,
    ROUND(AVG(b.total_price), 2)                      AS avg_booking_amount
FROM countries c
LEFT JOIN tours t       ON t.country_id = c.id
LEFT JOIN bookings b    ON b.tour_id = t.id
GROUP BY c.id, c.name
HAVING total_revenue > (
    SELECT AVG(total_revenue)
    FROM (
        SELECT SUM(b2.total_price) AS total_revenue
        FROM bookings b2
        GROUP BY b2.tour_id
    ) AS per_tour
)
ORDER BY total_revenue DESC;