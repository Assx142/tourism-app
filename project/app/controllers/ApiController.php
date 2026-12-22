<?php
/**
 * REST API контроллер (задание №4).
 * Эндпоинт /api/tours возвращает данные из БД в JSON.
 * Базовая проверка безопасности: токен в заголовке Authorization (Bearer),
 * ограничение по HTTP-методу GET.
 */
class ApiController extends Controller
{
    private Tour $tour;

    public function __construct()
    {
        $this->tour = new Tour();
    }

    /**
     * GET /api/tours — список туров (+ фильтр по стране через ?country_id=).
     */
    public function tours(): void
    {
        if (!$this->authorize()) {
            return;
        }

        $countryId = (int)($_GET['country_id'] ?? 0);
        $tours = $this->tour->getWithCountry($countryId);

        // Функция высшего порядка (callback) — обогащаем туры ценой
        $tours = Tour::mapTours($tours, [Tour::class, 'enrichTour']);

        $this->json([
            'status' => 'ok',
            'count'  => count($tours),
            'data'   => $tours,
        ]);
    }

    /**
     * GET /api/tours/{id} — один тур.
     */
    public function tourItem(int $id): void
    {
        if (!$this->authorize()) {
            return;
        }

        $tour = $this->tour->getById($id);
        if (!$tour) {
            $this->json(['status' => 'error', 'message' => 'Тур не найден'], 404);
            return;
        }

        $this->json(['status' => 'ok', 'data' => Tour::enrichTour($tour)]);
    }

    /**
     * Базовая проверка доступа:
     *  1) только метод GET (POST запрещён для чтения данных);
     *  2) токен в заголовке Authorization: Bearer <API_TOKEN>.
     */
    private function authorize(): bool
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->json(['status' => 'error', 'message' => 'Method not allowed'], 405);
            return false;
        }

        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if (preg_match('/^Bearer\s+(.+)$/i', $header, $m)) {
            $token = trim($m[1]);
        } else {
            $token = '';
        }

        if ($token === '' || !hash_equals(API_TOKEN, $token)) {
            $this->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
            return false;
        }

        return true;
    }
}