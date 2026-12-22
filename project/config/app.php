<?php
/**
 * Общие настройки приложения
 */
define('APP_NAME', 'Турагентство «Мир Путёвок»');
define('APP_VERSION', '1.0');
define('DEBUG', false);

// Бизнес-логика: надбавка за тип питания (руб./день на человека)
define('MEAL_TYPE_SURCHARGE', [
    'RO' => 0,     // Room Only — без питания
    'BB' => 1200,  // Bed & Breakfast — завтрак
    'HB' => 2500,  // Half Board — полупансион (завтрак + ужин)
    'AI' => 4800,  // All Inclusive — всё включено
    'UAI'=> 6500,  // Ultra All Inclusive
]);

// Токен для REST API (базовая защита эндпоинтов)
define('API_TOKEN', 'tourg_14_secret_key_2026');