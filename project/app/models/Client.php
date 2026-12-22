<?php
/**
 * Модель «Клиент» — вторая сущность варианта 12 (Турагентство).
 */
class Client extends Model
{
    protected string $table = 'clients';

    /**
     * Полный список клиентов (метод getAll() наследуется из Model).
     */

    /**
     * Демонстрация функции высшего порядка на данных клиентов:
     * нормализует ФИО в любом регистре в "Имя Фамилия".
     */
    public static function normalizeNames(array $clients, callable $cb): array
    {
        return array_map($cb, $clients);
    }
}