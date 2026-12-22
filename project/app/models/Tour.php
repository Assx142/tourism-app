<?php
/**
 * Модель «Тур» — основная сущность варианта 12 (Турагентство).
 * Помимо CRUD содержит бизнес-логику: расчёт стоимости тура с учётом
 * типа питания и выборку с фильтром по стране.
 */
class Tour extends Model
{
    protected string $table = 'tours';

    /**
     * Типы питания (справочник для форм).
     */
    public const MEAL_TYPES = [
        'RO'  => 'Без питания (RO)',
        'BB'  => 'Завтрак (BB)',
        'HB'  => 'Полупансион (HB)',
        'AI'  => 'Всё включено (AI)',
        'UAI' => 'Ультра всё включено (UAI)',
    ];

    /**
     * Расчёт полной стоимости тура.
     *
     * Формула: (base_price + суточная надбавка за тип питания) * дни * человек.
     *
     * @param float $basePrice  цена за сутки на одного человека (руб.)
     * @param int   $days       количество дней
     * @param int   $persons    количество человек
     * @param string $mealType  код типа питания (RO|BB|HB|AI|UAI)
     */
    public static function calculateCost(
        float $basePrice,
        int $days,
        int $persons,
        string $mealType
    ): float {
        $surcharge = MEAL_TYPE_SURCHARGE[strtoupper($mealType)] ?? 0;
        return round(($basePrice + $surcharge) * $days * $persons, 2);
    }

    /**
     * Список туров с названием страны (JOIN) с опциональным фильтром по стране.
     */
    public function getWithCountry(int $countryId = 0): array
    {
        $sql = "SELECT t.*, c.name AS country_name, c.code AS country_code
                FROM tours t
                LEFT JOIN countries c ON c.id = t.country_id";
        if ($countryId > 0) {
            $sql .= " WHERE t.country_id = ?";
        }
        $sql .= " ORDER BY t.created_at DESC, t.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($countryId > 0 ? [$countryId] : []);
        return $stmt->fetchAll();
    }

    /**
     * Список всех стран для фильтра.
     */
    public function getAllCountries(): array
    {
        return $this->db->query("SELECT id, name FROM countries ORDER BY name")
                        ->fetchAll();
    }

    /**
     * Функция высшего порядка (callback): принимает callback и применяет его
     * к каждому туру в массиве, полученном из БД.
     *
     * Пример использования: пересчёт стоимости по каждому типу питания.
     */
    public static function mapTours(array $tours, callable $callback): array
    {
        return array_map($callback, $tours);
    }

    /**
     * Реализация бизнес-логики: добавляет каждому туру вычисленные поля
     * total_price, meal_label и matched_by_meal.
     *
     * Используется как callback для mapTours (функция высшего порядка).
     */
    public static function enrichTour(array $tour): array
    {
        $tour['total_price'] = self::calculateCost(
            (float)$tour['base_price'],
            (int)$tour['days_count'],
            (int)$tour['persons_count'],
            $tour['meal_type']
        );
        $tour['meal_label'] = self::MEAL_TYPES[$tour['meal_type']] ?? $tour['meal_type'];
        return $tour;
    }

    /**
     * Возвращает список стран-справочников: [id => name].
     */
    public static function countryMap(array $rows): array
    {
        return array_column($rows, 'name', 'id');
    }
}