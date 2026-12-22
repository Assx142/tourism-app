<?php
/**
 * Контроллер для демонстрации кастомного обработчика ошибок (задание 6.4).
 * Намеренно вызывает ошибку (деление на ноль). Деление на ноль в PHP 8
 * выбрасывает DivisionByZeroError, который перехватывается ErrorHandler:
 * stack trace пишется в logs/error.log, пользователю же выводится только
 * корректная страница-заглушка 500 — без деталей на экран.
 */
class TestController extends Controller
{
    public function index(): void
    {
        $x = 10;
        $zero = 0;
        $result = $x / $zero; // Намеренное деление на ноль -> DivisionByZeroError

        // Код ниже не выполнится
        echo 'Деление на ноль не произошло: ' . $result;
    }
}